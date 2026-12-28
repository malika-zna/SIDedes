<?php

namespace App\Http\Controllers;

use App\Support\AdminLog;
use App\Support\LetterTemplate;
use App\Support\Officials;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Template surat untuk BAAK (akademik) dan HRD (kepegawaian). */
class TemplateController
{
  public const NUMBER_CODE = '/^[0-9]+(\.[0-9]+)*\/[A-Z]{1,6}$/';
  public const MESSAGES = [
    'required' => 'Kolom ini wajib diisi.', 'max' => 'Isian terlalu panjang.', 'in' => 'Pilihan tidak tersedia.',
    'number_code.regex' => 'Tulis seperti 2.3/SKT, yaitu angka, garis miring, lalu huruf besar.', 'number_code.unique' => 'Kode ini sudah dipakai jenis surat lain.',
  ];

  public function index(Request $request)
  {
    return $this->page($request, 'templates', ['templates' => LetterTemplate::of($this->book($request))]);
  }

  public function create(Request $request)
  {
    return $this->page($request, 'template-form', ['template' => null, 'book' => $this->book($request)]);
  }

  public function edit(Request $request, string $code)
  {
    return $this->page($request, 'template-form', ['template' => $this->own($request, $code), 'book' => $this->book($request)]);
  }

  public function store(Request $request)
  {
    $book = $this->book($request);
    $data = $this->input($request, $book, null) + $request->validate([
      'number_code' => ['required', 'string', 'max:20', 'regex:' . self::NUMBER_CODE, 'unique:letter_templates,number_code'],
      'signer' => ['required', Rule::in($book === 'HRD' ? ['KETUA'] : array_keys(Officials::LABELS))],
      'signature' => ['required', Rule::in(array_keys(LetterTemplate::SIGNATURES))],
    ], self::MESSAGES);
    $code = $this->newCode($data['name']);

    DB::table('letter_templates')->insert($data + ['code' => $code, 'book' => $book, 'updated_by' => $request->user()->name, 'created_at' => now(), 'updated_at' => now()]);
    AdminLog::write($request->user(), 'template', 'Template surat ditambahkan', $data['name'], ['subject_detail' => $data['number_code'], 'after' => $data['status']]);

    return $this->back($code, $data['status'], 'Template baru disimpan');
  }

  public function update(Request $request, string $code)
  {
    $template = $this->own($request, $code);
    $data = $this->input($request, $template->book, $template);
    DB::table('letter_templates')->where('code', $code)->update($data + ['updated_by' => $request->user()->name, 'updated_at' => now()]);
    AdminLog::write($request->user(), 'template', 'Template surat diperbarui', $data['name'], [
      'subject_detail' => $template->number_code, 'before' => $template->status, 'after' => $data['status'],
    ]);

    return $this->back($code, $data['status'], 'Perubahan template disimpan. Surat yang sudah terbit tidak ikut berubah.');
  }

  private function input(Request $request, string $book, ?object $template): array
  {
    $data = $request->validate([
      'name' => ['required', 'string', 'max:120', Rule::unique('letter_templates', 'name')->ignore($template?->code, 'code')],
      'heading' => 'required|string|max:150',
      'layout' => [$template ? 'nullable' : 'required', 'in:keterangan,permohonan'],
      'status' => 'required|in:Aktif,Draf',
      'fields' => 'required|array|min:1', 'fields.*' => ['string', Rule::in(array_keys(LetterTemplate::rowTokens($book)))],
      'basis' => 'nullable|string|max:2000', 'opening' => 'required|string|max:2000', 'middle' => 'nullable|string|max:1000',
      'body' => 'nullable|string|max:4000', 'closing' => 'required|string|max:1000', 'copies' => 'nullable|string|max:1000',
    ], self::MESSAGES + ['fields.required' => 'Pilih minimal satu data yang ditampilkan.', 'name.unique' => 'Nama ini sudah dipakai template lain.']);

    $unknown = [];
    foreach (['basis', 'opening', 'middle', 'body', 'closing', 'copies'] as $key) {
      $extra = array_diff(LetterTemplate::tokensIn((string) ($data[$key] ?? '')), array_keys(LetterTemplate::tokens($book)));
      if ($extra) {
        $unknown[$key] = 'Isian {' . implode('}, {', $extra) . '} tidak dikenal. Pakai isian yang ada di daftar.';
      }
    }
    if ($unknown) {
      throw ValidationException::withMessages($unknown);
    }

    $old = $template?->content ?? [];
    $labels = ($old['fields'] ?? []) + LetterTemplate::rowTokens($book);
    // Urutan baris lama dipertahankan, baris baru ditambahkan di belakang.
    $order = [...array_intersect(array_keys($old['fields'] ?? []), $data['fields']), ...array_diff($data['fields'], array_keys($old['fields'] ?? []))];
    $lines = fn(?string $text) => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    $text = fn(?string $value) => implode("\n", $lines($value));
    $layout = $template?->layout ?? $data['layout'];

    return [
      'name' => $data['name'], 'heading' => $data['heading'], 'layout' => $layout, 'status' => $data['status'],
      'content' => json_encode([
        'about' => $layout === 'permohonan' ? $data['heading'] : '',
        'basis' => $lines($data['basis'] ?? ''),
        'opening' => $text($data['opening']), 'signer_rows' => $old['signer_rows'] ?? 0, 'middle' => $text($data['middle'] ?? ''),
        'fields' => array_map(fn($key) => $labels[$key], array_combine($order, $order)),
        'body' => $text($data['body'] ?? ''), 'family' => $old['family'] ?? [],
        'closing' => $text($data['closing']), 'copies' => $lines($data['copies'] ?? ''),
      ], JSON_UNESCAPED_UNICODE),
    ];
  }

  /** Kode singkat dari huruf depan nama surat, misalnya Surat Izin Cuti menjadi SIC. */
  private function newCode(string $name): string
  {
    $words = preg_split('/[^A-Za-z]+/', $name, -1, PREG_SPLIT_NO_EMPTY);
    $base = strtoupper(substr(implode('', array_map(fn($word) => $word[0], $words)), 0, 4)) ?: 'S';
    $code = $base;
    for ($i = 2; LetterTemplate::find($code) || in_array($code, ['AKD', 'HRD'], true) || strlen($code) < 2; $i++) {
      $code = substr($base, 0, 5 - strlen((string) $i)) . $i;
    }

    return $code;
  }

  private function book(Request $request): string
  {
    return match ($request->user()->role) {
      'BAAK' => 'AKD',
      'HRD' => 'HRD',
      default => abort(403),
    };
  }

  private function own(Request $request, string $code): object
  {
    $template = LetterTemplate::find($code);
    abort_unless($template && $template->book === $this->book($request), 404, 'Template tidak ditemukan.');

    return $template;
  }

  private function back(string $code, string $status, string $notice)
  {
    return redirect()->route('templates', ['status' => $status === 'Draf' ? 'Draf' : null, 'pilih' => $code])->with('notice', $notice);
  }

  private function page(Request $request, string $view, array $data)
  {
    $role = strtolower($request->user()->role);
    $codes = LetterTemplate::codes($this->book($request));

    return view("{$role}.{$view}", $data + [
      'pendingCount' => DB::table('letters')->whereIn('category', $codes)->where('status', 'Menunggu Verifikasi')->count(),
    ]);
  }
}
