<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LetterController
{
    private const ACADEMIC = ['AK', 'PP', 'IP'];
    private const PERSONNEL = ['SK', 'ST', 'SKK'];
    private const TYPES = [
        'AK' => ['Surat Aktif Kuliah', 'Instansi tujuan', 'Dengan ini menerangkan bahwa mahasiswa tersebut tercatat aktif mengikuti perkuliahan.'],
        'PP' => ['Surat Pengantar Penelitian', 'Judul dan lokasi penelitian', 'Dengan ini kami mengantar mahasiswa tersebut untuk melaksanakan kegiatan penelitian sesuai rincian di bawah.'],
        'IP' => ['Surat Izin Praktik', 'Lokasi dan periode praktik', 'Dengan ini kami memberikan izin kepada mahasiswa tersebut untuk mengikuti kegiatan praktik sesuai rincian di bawah.'],
        'SK' => ['Surat Keputusan', 'Pokok keputusan', 'STIKES Malang menetapkan keputusan kepegawaian sebagaimana tercantum di bawah.'],
        'ST' => ['Surat Tugas', 'Tugas, lokasi, dan periode', 'STIKES Malang memberikan tugas kepada pegawai terkait sebagaimana tercantum di bawah.'],
        'SKK' => ['Surat Keterangan Kerja', 'Jabatan dan unit kerja', 'STIKES Malang menerangkan status kerja pegawai terkait sebagaimana tercantum di bawah.'],
    ];

    public function dashboard(Request $request)
    {
        $letters = $this->baseListQuery($request)->limit(4)->get();
        $stats = $this->statsFor($request);

        return view('sidedes.dashboard', [
            'types' => self::TYPES,
            'stats' => $stats,
            'pendingCount' => $stats['pending'],
            'recentLetters' => $letters,
        ]);
    }

    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = $this->baseListQuery($request);

        if (is_string($status) && $status !== '' && $status !== 'Semua status') {
            $query->where('letters.status', $status);
        }

        $stats = $this->statsFor($request);

        return view('sidedes.letters', [
            'types' => self::TYPES,
            'statuses' => ['Draft', 'Menunggu Verifikasi', 'Diproses', 'Terbit', 'Ditolak'],
            'activeStatus' => $status ?: 'Semua status',
            'pendingCount' => $stats['pending'],
            'letters' => $query->get(),
        ]);
    }

    public function show(Request $request, string $id)
    {
        $letter = $this->baseListQuery($request)
            ->where('letters.id', $id)
            ->first();

        abort_unless($letter, 404, 'Surat tidak ditemukan.');

        $stats = $this->statsFor($request);
        $actor = $request->user();
        $isAcademic = in_array($letter->category, self::ACADEMIC, true);
        $isInitial = $letter->status === 'Menunggu Verifikasi';

        $canReview = in_array($letter->status, ['Menunggu Verifikasi', 'Diproses'], true) && (
            ($isAcademic && $actor->role === 'BAAK')
            || (! $isAcademic && $isInitial && $actor->role === 'HRD' && (int) $actor->id !== (int) $letter->owner_id)
            || (! $isAcademic && ! $isInitial && $actor->role === 'ADMIN' && (int) $actor->id !== (int) $letter->reviewed_by)
        );

        return view('sidedes.show', [
            'types' => self::TYPES,
            'pendingCount' => $stats['pending'],
            'letter' => $letter,
            'canEditDraft' => $letter->status === 'Draft' && (int) $letter->owner_id === (int) $actor->id,
            'canReview' => $canReview,
            'hrdSelfPending' => $actor->role === 'HRD' && (int) $letter->owner_id === (int) $actor->id && $isInitial,
        ]);
    }

    public function create(Request $request)
    {
        $data = $this->input($request);
        $id = (string) Str::uuid();

        DB::transaction(function () use ($request, $data, $id) {
            DB::table('letters')->insert($data + [
                'id' => $id,
                'owner_id' => $request->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->audit($request, $id, 'Membuat surat');
            if ($data['status'] !== 'Draft') {
                $this->audit($request, $id, 'Mengajukan surat');
            }
        });

        $message = $data['status'] === 'Draft'
            ? 'Draf surat disimpan.'
            : 'Surat diajukan dan menunggu verifikasi.';

        return redirect()->route('letters.index')->with('notice', $message);
    }

    public function update(Request $request, string $id)
    {
        $data = $this->input($request);

        DB::transaction(function () use ($request, $id, $data) {
            $letter = DB::table('letters')
                ->where('owner_id', $request->user()->id)
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($letter, 404, 'Surat tidak ditemukan.');
            abort_unless($letter->status === 'Draft', 409, 'Hanya draf yang dapat diubah.');

            DB::table('letters')
                ->where('id', $id)
                ->update($data + ['updated_at' => now()]);

            $this->audit($request, $id, $data['status'] === 'Draft' ? 'Mengubah draf' : 'Mengajukan surat');
        }, 3);

        return redirect()->route('letters.show', $id)->with('notice', 'Perubahan surat disimpan.');
    }

    public function review(Request $request, string $id)
    {
        $actor = $request->user();
        abort_unless(in_array($actor->role, ['BAAK', 'HRD', 'ADMIN'], true), 403, 'Anda tidak dapat meninjau surat.');

        $data = $request->validate([
            'decision' => 'required|in:advance,reject',
            'note' => 'nullable|required_if:decision,reject|string|max:500',
        ]);

        DB::transaction(function () use ($request, $id, $actor, $data) {
            $letter = $this->visible($request)
                ->where('letters.id', $id)
                ->lockForUpdate()
                ->first([
                    'letters.id', 'letters.owner_id', 'letters.category', 'letters.status',
                    'letters.purpose', 'letters.detail', 'letters.subject', 'letters.reviewed_by',
                ]);

            abort_unless($letter, 404, 'Surat tidak ditemukan.');
            abort_unless(in_array($letter->status, ['Menunggu Verifikasi', 'Diproses'], true), 409, 'Status surat sudah berubah.');

            $academic = in_array($letter->category, self::ACADEMIC, true);
            $initial = $letter->status === 'Menunggu Verifikasi';
            $allowed = $academic
                ? $actor->role === 'BAAK'
                : ($initial
                    ? $actor->role === 'HRD' && (int) $actor->id !== (int) $letter->owner_id
                    : $actor->role === 'ADMIN' && (int) $actor->id !== (int) $letter->reviewed_by);

            abort_unless($allowed, 403, 'Tahap ini memerlukan pejabat lain yang berwenang.');

            $changes = ['updated_at' => now(), 'note' => $data['note'] ?? null];
            if ($data['decision'] === 'reject') {
                $changes['status'] = 'Ditolak';
                $action = 'Menolak surat';
            } elseif ($initial) {
                $changes['status'] = 'Diproses';
                $changes['reviewed_by'] = $actor->id;
                $action = 'Menyetujui verifikasi';
            } else {
                $changes += $this->issue($letter, $actor->id);
                $action = 'Menyetujui penerbitan';
            }

            DB::table('letters')->where('id', $id)->update($changes);
            $this->audit($request, $id, $action);
        }, 3);

        return redirect()->route('letters.show', $id)->with('notice', 'Status surat diperbarui.');
    }

    public function validatePage(Request $request)
    {
        $token = trim((string) $request->query('token', ''));
        $result = null;
        $error = null;

        if ($token !== '') {
            if (! preg_match('/^[A-Za-z0-9]{48}$/', $token)) {
                $error = 'Format kode validasi tidak sesuai.';
            } else {
                $result = $this->findVerifiedLetter($token);
                if (! $result) {
                    $error = 'Kode validasi tidak ditemukan atau surat belum terbit.';
                }
            }
        }

        return view('sidedes.validate', [
            'types' => self::TYPES,
            'token' => $token,
            'result' => $result,
            'error' => $error,
        ]);
    }

    public function validateToken(string $token)
    {
        $result = $this->findVerifiedLetter($token);
        abort_unless($result, 404, 'Kode validasi tidak ditemukan.');

        return response()
            ->view('sidedes.validate', [
                'types' => self::TYPES,
                'token' => $token,
                'result' => $result,
                'error' => null,
            ])
            ->header('Cache-Control', 'no-store');
    }

    public function pdf(Request $request, string $id)
    {
        $letter = $this->visible($request)
            ->where('letters.id', $id)
            ->where('letters.status', 'Terbit')
            ->first(['letters.pdf_base64']);

        abort_unless($letter, 404, 'Surat terbit tidak ditemukan.');

        $file = base64_decode($letter->pdf_base64, true);
        abort_unless($file !== false && str_starts_with($file, '%PDF-'), 500, 'File PDF tidak tersedia.');

        $this->audit($request, $id, 'Mengunduh PDF');

        return response($file, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Surat-'.$id.'.pdf"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function activity(Request $request)
    {
        abort_unless($request->user()->role === 'ADMIN', 403, 'Log hanya tersedia untuk ADMIN.');

        $logs = DB::table('letter_activity')
            ->orderByDesc('id')
            ->limit(200)
            ->get(['id', 'actor', 'actor_id', 'letter_id', 'action', 'created_at'])
            ->map(function ($row) {
                $row->created_at = Carbon::parse($row->created_at, 'UTC')->timezone('Asia/Jakarta');
                return $row;
            });

        $stats = $this->statsFor($request);

        return view('sidedes.activity', [
            'logs' => $logs,
            'pendingCount' => $stats['pending'],
        ]);
    }

    private function baseListQuery(Request $request): Builder
    {
        return $this->visible($request)
            ->join('users as owner', 'owner.id', '=', 'letters.owner_id')
            ->orderByDesc('letters.created_at')
            ->orderByDesc('letters.id')
            ->select([
                'letters.id', 'letters.owner_id', 'letters.category', 'letters.status',
                'letters.purpose', 'letters.detail', 'letters.subject', 'letters.number',
                'letters.note', 'letters.created_at', 'letters.reviewed_by',
                'owner.name as owner_name',
            ]);
    }

    private function statsFor(Request $request): array
    {
        $rows = $this->visible($request)
            ->select('letters.status', DB::raw('COUNT(*) as total'))
            ->groupBy('letters.status')
            ->pluck('total', 'status');

        return [
            'total' => (int) $rows->sum(),
            'pending' => (int) ($rows['Menunggu Verifikasi'] ?? 0),
            'processing' => (int) ($rows['Diproses'] ?? 0),
            'issued' => (int) ($rows['Terbit'] ?? 0),
        ];
    }

    private function findVerifiedLetter(string $token): ?object
    {
        return DB::table('letters')
            ->where('status', 'Terbit')
            ->where('token_hash', hash('sha256', $token))
            ->first(['category', 'number', 'issued_at']);
    }

    private function visible(Request $request): Builder
    {
        $user = $request->user();
        $query = DB::table('letters');

        return match ($user->role) {
            'MAHASISWA' => $query->where('letters.owner_id', $user->id),
            'BAAK' => $query->whereIn('letters.category', self::ACADEMIC)->where('letters.status', '<>', 'Draft'),
            'HRD' => $query->whereIn('letters.category', self::PERSONNEL)->where(function ($q) use ($user) {
                $q->where('letters.status', '<>', 'Draft')->orWhere('letters.owner_id', $user->id);
            }),
            'ADMIN' => $query,
            default => abort(403),
        };
    }

    private function input(Request $request): array
    {
        $role = $request->user()->role;
        abort_unless(in_array($role, ['MAHASISWA', 'HRD'], true), 403, 'Peran Anda tidak dapat mengajukan surat.');

        return $request->validate([
            'category' => ['required', Rule::in($role === 'MAHASISWA' ? self::ACADEMIC : self::PERSONNEL)],
            'purpose' => 'required|string|max:240',
            'detail' => 'required|string|max:2000',
            'subject' => $role === 'HRD' ? 'required|string|max:180' : 'prohibited',
            'status' => 'required|in:Draft,Menunggu Verifikasi',
        ]);
    }

    private function issue(object $letter, int $actor): array
    {
        $issued = now('Asia/Jakarta');
        $key = ['category' => $letter->category, 'year' => $issued->year];

        DB::table('letter_sequences')->insertOrIgnore($key + ['last_number' => 0]);
        $sequence = DB::table('letter_sequences')->where($key)->lockForUpdate()->first()->last_number + 1;
        DB::table('letter_sequences')->where($key)->update(['last_number' => $sequence]);

        $number = sprintf('%03d/%s/STIKES/%d', $sequence, $letter->category, $issued->year);
        $token = Str::random(48);
        $url = rtrim(config('app.url'), '/').'/validate/'.$token;
        $qr = (new SvgWriter())->write(QrCode::create($url)->setSize(260)->setMargin(12))->getDataUri();
        $owner = DB::table('users')->where('id', $letter->owner_id)->first(['name', 'nim', 'prodi']);

        [$title, $label, $intro] = self::TYPES[$letter->category];

        $html = view('letter', [
            'number' => $number,
            'issued' => $issued->locale('id')->translatedFormat('j F Y'),
            'title' => $title,
            'label' => $label,
            'intro' => $intro,
            'qr' => $qr,
            'token' => $token,
            'name' => $letter->subject ?? $owner->name,
            'nim' => $letter->subject ? null : $owner->nim,
            'prodi' => $letter->subject ? null : $owner->prodi,
            'purpose' => $letter->purpose,
            'detail' => $letter->detail,
        ])->render();

        $options = new Options([
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
            'defaultFont' => 'DejaVu Sans',
        ]);
        $pdf = new Dompdf($options);
        $pdf->setPaper('A4');
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->render();

        return [
            'status' => 'Terbit',
            'number' => $number,
            'issued_by' => $actor,
            'issued_at' => now(),
            'token_hash' => hash('sha256', $token),
            'pdf_base64' => base64_encode($pdf->output()),
        ];
    }

    private function audit(Request $request, string $id, string $action): void
    {
        DB::table('letter_activity')->insert([
            'actor_id' => $request->user()->id,
            'actor' => $request->user()->name,
            'letter_id' => $id,
            'action' => $action,
            'created_at' => now(),
        ]);
    }
}

// namespace App\Http\Controllers;

// use Dompdf\Dompdf;
// use Dompdf\Options;
// use Endroid\QrCode\QrCode;
// use Endroid\QrCode\Writer\SvgWriter;
// use Illuminate\Database\Query\Builder;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Str;
// use Illuminate\Validation\Rule;

// class LetterController
// {
//     private const ACADEMIC = ['AK', 'PP', 'IP'];
//     private const PERSONNEL = ['SK', 'ST', 'SKK'];
//     private const TYPES = [
//         'AK' => ['Surat Aktif Kuliah', 'Instansi tujuan', 'Dengan ini menerangkan bahwa mahasiswa tersebut tercatat aktif mengikuti perkuliahan.'],
//         'PP' => ['Surat Pengantar Penelitian', 'Judul dan lokasi penelitian', 'Dengan ini kami mengantar mahasiswa tersebut untuk melaksanakan kegiatan penelitian sesuai rincian di bawah.'],
//         'IP' => ['Surat Izin Praktik', 'Lokasi dan periode praktik', 'Dengan ini kami memberikan izin kepada mahasiswa tersebut untuk mengikuti kegiatan praktik sesuai rincian di bawah.'],
//         'SK' => ['Surat Keputusan', 'Pokok keputusan', 'STIKES Malang menetapkan keputusan kepegawaian sebagaimana tercantum di bawah.'],
//         'ST' => ['Surat Tugas', 'Tugas, lokasi, dan periode', 'STIKES Malang memberikan tugas kepada pegawai terkait sebagaimana tercantum di bawah.'],
//         'SKK' => ['Surat Keterangan Kerja', 'Jabatan dan unit kerja', 'STIKES Malang menerangkan status kerja pegawai terkait sebagaimana tercantum di bawah.'],
//     ];

//     public function index(Request $request)
//     {
//         return $this->visible($request)->join('users as owner', 'owner.id', '=', 'letters.owner_id')
//             ->orderByDesc('letters.created_at')->orderByDesc('letters.id')
//             ->get(['letters.id', 'letters.owner_id', 'letters.category', 'letters.status', 'letters.purpose', 'letters.detail', 'letters.subject',
//                 'letters.number', 'letters.note', 'letters.created_at', 'letters.reviewed_by', 'owner.name as owner_name'])
//             ->map(function ($row) {
//                 $row->created_at = \Illuminate\Support\Carbon::parse($row->created_at, 'UTC')->toISOString();
//                 return $row;
//             });
//     }

//     public function create(Request $request)
//     {
//         $data = $this->input($request);
//         $id = (string) Str::uuid();
//         DB::transaction(function () use ($request, $data, $id) {
//             DB::table('letters')->insert($data + [
//                 'id' => $id, 'owner_id' => $request->user()->id, 'created_at' => now(), 'updated_at' => now(),
//             ]);
//             $this->audit($request, $id, 'Membuat surat');
//             if ($data['status'] !== 'Draft') {
//                 $this->audit($request, $id, 'Mengajukan surat');
//             }
//         });
//         return response()->json(['id' => $id], 201);
//     }

//     public function update(Request $request, string $id)
//     {
//         $data = $this->input($request);
//         DB::transaction(function () use ($request, $id, $data) {
//             $letter = DB::table('letters')->where('owner_id', $request->user()->id)->where('id', $id)->lockForUpdate()->first();
//             abort_unless($letter, 404, 'Surat tidak ditemukan.');
//             abort_unless($letter->status === 'Draft', 409, 'Hanya draf yang dapat diubah.');
//             DB::table('letters')->where('id', $id)->update($data + ['updated_at' => now()]);
//             $this->audit($request, $id, $data['status'] === 'Draft' ? 'Mengubah draf' : 'Mengajukan surat');
//         }, 3);
//         return response()->json(['ok' => true]);
//     }

//     public function review(Request $request, string $id)
//     {
//         $actor = $request->user();
//         abort_unless(in_array($actor->role, ['BAAK', 'HRD', 'ADMIN'], true), 403, 'Anda tidak dapat meninjau surat.');
//         $data = $request->validate([
//             'decision' => 'required|in:advance,reject',
//             'note' => 'nullable|required_if:decision,reject|string|max:500',
//         ]);
//         DB::transaction(function () use ($request, $id, $actor, $data) {
//             $letter = $this->visible($request)->where('id', $id)->lockForUpdate()
//                 ->first(['id', 'owner_id', 'category', 'status', 'purpose', 'detail', 'subject', 'reviewed_by']);
//             abort_unless($letter, 404, 'Surat tidak ditemukan.');
//             abort_unless(in_array($letter->status, ['Menunggu Verifikasi', 'Diproses'], true), 409, 'Status surat sudah berubah.');
//             $academic = in_array($letter->category, self::ACADEMIC, true);
//             $initial = $letter->status === 'Menunggu Verifikasi';
//             $allowed = $academic ? $actor->role === 'BAAK' : ($initial
//                 ? $actor->role === 'HRD' && (int) $actor->id !== (int) $letter->owner_id
//                 : $actor->role === 'ADMIN' && (int) $actor->id !== (int) $letter->reviewed_by);
//             abort_unless($allowed, 403, 'Tahap ini memerlukan pejabat lain yang berwenang.');

//             $changes = ['updated_at' => now(), 'note' => $data['note'] ?? null];
//             if ($data['decision'] === 'reject') {
//                 $changes['status'] = 'Ditolak';
//                 $action = 'Menolak surat';
//             } elseif ($initial) {
//                 $changes['status'] = 'Diproses';
//                 $changes['reviewed_by'] = $actor->id;
//                 $action = 'Menyetujui verifikasi';
//             } else {
//                 $changes += $this->issue($letter, $actor->id);
//                 $action = 'Menyetujui penerbitan';
//             }
//             DB::table('letters')->where('id', $id)->update($changes);
//             $this->audit($request, $id, $action);
//         }, 3);
//         return response()->json(['ok' => true]);
//     }

//     public function validateToken(string $token)
//     {
//         $letter = DB::table('letters')->where('status', 'Terbit')->where('token_hash', hash('sha256', $token))
//             ->first(['category', 'number', 'issued_at']);
//         abort_unless($letter, 404, 'Kode validasi tidak ditemukan.');
//         return response()->json($letter)->header('Cache-Control', 'no-store');
//     }

//     public function pdf(Request $request, string $id)
//     {
//         $letter = $this->visible($request)->where('id', $id)->where('status', 'Terbit')->first(['pdf_base64']);
//         abort_unless($letter, 404, 'Surat terbit tidak ditemukan.');
//         $file = base64_decode($letter->pdf_base64, true);
//         abort_unless($file !== false && str_starts_with($file, '%PDF-'), 500, 'File PDF tidak tersedia.');
//         $this->audit($request, $id, 'Mengunduh PDF');
//         return response($file, 200, [
//             'Content-Type' => 'application/pdf',
//             'Content-Disposition' => 'attachment; filename="Surat-'.$id.'.pdf"',
//             'X-Content-Type-Options' => 'nosniff',
//         ]);
//     }

//     public function activity(Request $request)
//     {
//         abort_unless($request->user()->role === 'ADMIN', 403, 'Log hanya tersedia untuk ADMIN.');
//         return DB::table('letter_activity')->orderByDesc('id')->limit(200)
//             ->get(['id', 'actor', 'actor_id', 'letter_id', 'action', 'created_at'])
//             ->map(function ($row) {
//                 $row->created_at = \Illuminate\Support\Carbon::parse($row->created_at, 'UTC')->toISOString();
//                 return $row;
//             });
//     }

//     private function visible(Request $request): Builder
//     {
//         $user = $request->user();
//         $query = DB::table('letters');
//         return match ($user->role) {
//             'MAHASISWA' => $query->where('letters.owner_id', $user->id),
//             'BAAK' => $query->whereIn('letters.category', self::ACADEMIC)->where('letters.status', '<>', 'Draft'),
//             'HRD' => $query->whereIn('letters.category', self::PERSONNEL)->where(function ($q) use ($user) {
//                 $q->where('letters.status', '<>', 'Draft')->orWhere('letters.owner_id', $user->id);
//             }),
//             'ADMIN' => $query,
//             default => abort(403),
//         };
//     }

//     private function input(Request $request): array
//     {
//         $role = $request->user()->role;
//         abort_unless(in_array($role, ['MAHASISWA', 'HRD'], true), 403, 'Peran Anda tidak dapat mengajukan surat.');
//         return $request->validate([
//             'category' => ['required', Rule::in($role === 'MAHASISWA' ? self::ACADEMIC : self::PERSONNEL)],
//             'purpose' => 'required|string|max:240',
//             'detail' => 'required|string|max:2000',
//             'subject' => $role === 'HRD' ? 'required|string|max:180' : 'prohibited',
//             'status' => 'required|in:Draft,Menunggu Verifikasi',
//         ]);
//     }

//     private function issue(object $letter, int $actor): array
//     {
//         $issued = now('Asia/Jakarta');
//         $key = ['category' => $letter->category, 'year' => $issued->year];
//         DB::table('letter_sequences')->insertOrIgnore($key + ['last_number' => 0]);
//         $sequence = DB::table('letter_sequences')->where($key)->lockForUpdate()->first()->last_number + 1;
//         DB::table('letter_sequences')->where($key)->update(['last_number' => $sequence]);
//         $number = sprintf('%03d/%s/STIKES/%d', $sequence, $letter->category, $issued->year);

//         $token = Str::random(48);
//         $url = rtrim(config('app.url'), '/').'/?token='.$token;
//         $qr = (new SvgWriter())->write(QrCode::create($url)->setSize(260)->setMargin(12))->getDataUri();
//         $owner = DB::table('users')->where('id', $letter->owner_id)->first(['name', 'nim', 'prodi']);
//         [$title, $label, $intro] = self::TYPES[$letter->category];
//         $html = view('letter', [
//             'number' => $number, 'issued' => $issued->locale('id')->translatedFormat('j F Y'),
//             'title' => $title, 'label' => $label, 'intro' => $intro, 'qr' => $qr, 'token' => $token,
//             'name' => $letter->subject ?? $owner->name, 'nim' => $letter->subject ? null : $owner->nim,
//             'prodi' => $letter->subject ? null : $owner->prodi,
//             'purpose' => $letter->purpose, 'detail' => $letter->detail,
//         ])->render();
//         $options = new Options(['isRemoteEnabled' => false, 'isPhpEnabled' => false, 'defaultFont' => 'DejaVu Sans']);
//         $pdf = new Dompdf($options);
//         $pdf->setPaper('A4');
//         $pdf->loadHtml($html, 'UTF-8');
//         $pdf->render();
//         return [
//             'status' => 'Terbit', 'number' => $number, 'issued_by' => $actor,
//             'issued_at' => now(), 'token_hash' => hash('sha256', $token), 'pdf_base64' => base64_encode($pdf->output()),
//         ];
//     }

//     private function audit(Request $request, string $id, string $action): void
//     {
//         DB::table('letter_activity')->insert([
//             'actor_id' => $request->user()->id, 'actor' => $request->user()->name, 'letter_id' => $id,
//             'action' => $action, 'created_at' => now(),
//         ]);
//     }
// }
