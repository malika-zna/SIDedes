@extends('layouts.hrd', ['breadcrumb' => 'Dasbor', 'active' => 'dashboard'])

@section('content')
  @php
    use App\Support\BaakUi;
    $firstName = explode(' ', trim(($previewUser ?? auth()->user())->name))[0];
  @endphp

  <x-baak.heading :title="'Halo, ' . $firstName" description="Ringkasan surat kepegawaian bulan ini"><x-baak.today /></x-baak.heading>

  <x-baak.hero label="Prioritas hari ini" :title="$stats['pending'] > 0 ? $stats['pending'] . ' permohonan perlu ditinjau' : 'Semua permohonan sudah ditinjau'"
    text="Tinjau dokumen pegawai dan siapkan surat dari template" :href="BaakUi::url('/letters')" button="Tinjau permohonan" icon="inbox-green-16"
    :done="$stats['issued']" :total="$stats['total']" caption="permohonan bulan ini sudah terbit" />

  <div class="grid grid-cols-2 gap-3.5 xl:grid-cols-4">
    <x-baak.metric label="Permohonan masuk" :value="$stats['total']" :hint="'Bulan ' . BaakUi::date(now(), 'F')" icon="inbox-green-16" tone="green" />
    <x-baak.metric label="Menunggu tinjauan" :value="$stats['pending']" hint="Perlu Anda tinjau" icon="clock-amber-16" tone="amber" />
    <x-baak.metric label="Surat terbit" :value="$stats['issued']" hint="Bisa diunduh atau diambil" icon="send-blue-16" tone="blue" />
    <x-baak.metric label="Perlu revisi" :value="$stats['revision']" hint="Menunggu perbaikan pegawai" icon="edit-red-16" tone="red" />
  </div>

  <div class="grid items-stretch gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_330px]">
    <x-baak.recent title="Permohonan pegawai terbaru" description="Dari dosen dan tenaga kependidikan" :letters="$recentLetters" :href="BaakUi::url('/letters')" empty="Belum ada permohonan" />
    <x-baak.bars title="Jenis surat teratas" :description="'Dari ' . $stats['total'] . ' permohonan bulan ini'" :totals="$categoryTotals" empty="Belum ada permohonan" />
  </div>
@endsection
