@extends('layouts.mahasiswa', ['breadcrumb' => 'Pengajuan saya', 'active' => 'letters'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterForm;
    use App\Support\MahasiswaUi;
    use Illuminate\View\ComponentAttributeBag;

    $data = BaakUi::letter($letter);
    $wet = $data->signature === 'Basah';
    [$description, $history] = match ($data->status) {
      'Terbit' => [$wet ? "{$data->title} sudah diterbitkan. Ambil surat asli di loket BAAK" : "{$data->title} sudah diterbitkan dan siap diunduh", 'Riwayat pemeriksaan hingga surat siap diunduh'],
      'Perlu revisi' => ["Tinjau catatan BAAK dan perbaiki pengajuan {$data->title} Anda", 'Riwayat pemeriksaan dan langkah yang perlu Anda lakukan'],
      'Ditolak' => ["Pengajuan {$data->title} Anda tidak dapat diproses", 'Riwayat pemeriksaan pengajuan Anda'],
      default => ["Pantau proses verifikasi dan penerbitan {$data->title} Anda", 'Tahapan pengajuan ditampilkan hingga surat diterbitkan'],
    };
    $submitted = LetterForm::summary($letter->details_data ?? []);
    $notes = LetterForm::notes($letter);
  @endphp

  <x-baak.heading title="Status pengajuan" :description="$description" />
  <x-mahasiswa.banner :title="$data->title" :reference="$data->ref" :status="$data->status" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <div class="flex min-w-0 flex-col gap-4">
      <x-baak.card class="flex flex-col gap-3.5 px-[22px] py-5">
        <div>
          <h2 class="text-[20px]/[28px] font-bold">Riwayat status</h2>
          <p class="mt-1 text-[13px]/[18px] text-baak-muted">{{ $history }}</p>
        </div>
        <x-mahasiswa.timeline :steps="MahasiswaUi::timeline($letter, $activity ?? [])" />

        @if($data->status === 'Terbit')
          <x-mahasiswa.callout :title="$data->file" icon="download-success-18" tone="green">
            Dokumen sudah diterbitkan oleh BAAK dan siap diunduh dalam format PDF
            <x-slot:action>
              <x-baak.button large variant="primary" icon="download-white-18" :attributes="new ComponentAttributeBag(MahasiswaUi::download($data->id))">Unduh surat</x-baak.button>
            </x-slot:action>
          </x-mahasiswa.callout>
          @if($wet)
            <x-mahasiswa.callout :title="$data->picked_up_at ? 'Surat asli sudah diambil' : 'Surat asli bertanda tangan basah'" icon="info-blue-17" tone="blue">
              {{ $data->picked_up_at ? 'Diambil pada ' . BaakUi::dateTime($data->picked_up_at) : "Datang ke loket BAAK pada jam kerja dan sebutkan nomor {$data->ref}. Petugas mencatat tanggal pengambilannya." }}
            </x-mahasiswa.callout>
          @endif
        @elseif($data->status === 'Perlu revisi')
          <x-mahasiswa.callout title="Catatan BAAK" icon="info-blue-17" tone="blue">
            {{ $data->note ?? 'BAAK meminta Anda memeriksa kembali isian pengajuan ini' }}
            <x-slot:action>
              <x-baak.button large variant="primary" :href="MahasiswaUi::letterUrl($data->id, 'edit')">Perbaiki pengajuan</x-baak.button>
            </x-slot:action>
          </x-mahasiswa.callout>
        @elseif($data->status === 'Ditolak')
          <x-mahasiswa.callout title="Catatan BAAK" icon="info-red-17" tone="red">
            {{ $data->note ?? 'Hubungi BAAK untuk mengetahui alasan penolakan' }}
            <x-slot:action>
              <x-baak.button large :href="MahasiswaUi::url('/letters/create')">Ajukan surat baru</x-baak.button>
            </x-slot:action>
          </x-mahasiswa.callout>
        @elseif($data->status === 'Draft')
          <x-mahasiswa.callout title="Pengajuan belum dikirim" icon="info-green-17">
            Lengkapi isian lalu kirim agar masuk ke antrean BAAK
            <x-slot:action>
              <x-baak.button large variant="primary" :href="MahasiswaUi::letterUrl($data->id, 'edit')">Lengkapi pengajuan</x-baak.button>
            </x-slot:action>
          </x-mahasiswa.callout>
        @else
          <x-mahasiswa.callout title="Belum ada tindakan yang diperlukan" icon="info-green-17">Jika BAAK meminta revisi, instruksi akan muncul di halaman ini</x-mahasiswa.callout>
        @endif
      </x-baak.card>

      @if($submitted || $notes !== '')
        <x-baak.card class="overflow-hidden">
          <details class="group">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-[22px] py-4 [&::-webkit-details-marker]:hidden">
              <span>
                <span class="block text-[16px]/[23px] font-bold">Data yang diajukan</span>
                <span class="mt-0.5 block text-[12px]/[17px] text-baak-muted">Isian formulir yang diperiksa BAAK</span>
              </span>
              <x-baak.icon name="chevron-down-15" class="transition-transform group-open:rotate-180" />
            </summary>
            <dl class="grid gap-x-4 gap-y-[15px] border-t border-baak-line px-[22px] py-5 sm:grid-cols-2">
              @foreach($submitted as $label => $value)
                <x-baak.field :label="$label">{{ $value }}</x-baak.field>
              @endforeach
              @if($notes !== '')
                <div class="sm:col-span-2"><x-baak.field label="Keterangan tambahan">{{ $notes }}</x-baak.field></div>
              @endif
            </dl>
          </details>
        </x-baak.card>
      @endif
    </div>

    <x-mahasiswa.details :letter="$data" />
  </div>

  <div><x-baak.button large :href="MahasiswaUi::url('/letters')" icon="back-green-16">Kembali ke Pengajuan saya</x-baak.button></div>
@endsection
