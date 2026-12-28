<?php

namespace App\Support;

use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Penomoran surat dan pembuatan PDF. Panggil di dalam transaksi database. */
final class LetterIssuer
{
  /** Nomor pengajuan, misalnya AKD-2026-048. */
  public static function reference(string $category): string
  {
    $book = LetterTemplate::book($category);
    $year = now('Asia/Jakarta')->year;

    return sprintf('%s-%d-%03d', $book, $year, self::nextSequence("R-{$book}", $year));
  }

  /** Kolom yang berubah saat surat diterbitkan: nomor, tanda tangan, token QR, dan PDF. */
  public static function issue(object $letter, int $actor, string $signature): array
  {
    $issued = now('Asia/Jakarta');
    // Satu urutan nomor untuk semua surat dalam satu buku, sama seperti buku agenda.
    $sequence = self::nextSequence(LetterTemplate::book($letter->category), $issued->year);
    $number = LetterTemplate::number($letter->category, $sequence, $issued);
    $token = Str::random(48);
    $url = rtrim((string) config('app.url'), '/') . '/validate/' . $token;
    $letter->details_data = json_decode((string) $letter->details, true) ?: [];
    $document = LetterTemplate::document($letter);

    $html = view('letter', [
      'doc' => $document,
      'number' => $number,
      'issued' => LetterTemplate::longDate($issued),
      'signature' => $signature,
      'qr' => (new SvgWriter())->write(QrCode::create($url)->setSize(260)->setMargin(12))->getDataUri(),
      'token' => $token,
    ])->render();

    $pdf = new Dompdf(new Options(['isRemoteEnabled' => false, 'isPhpEnabled' => false, 'defaultFont' => 'DejaVu Serif']));
    $pdf->setPaper('A4');
    $pdf->loadHtml($html, 'UTF-8');
    $pdf->render();

    return [
      'status' => 'Terbit',
      'number' => $number,
      'signature' => $signature,
      'issued_by' => $actor,
      'issued_at' => now(),
      'updated_at' => now(),
      'token_hash' => hash('sha256', $token),
      'pdf_base64' => base64_encode($pdf->output()),
      'document' => json_encode($document, JSON_UNESCAPED_UNICODE),
    ];
  }

  /** Baris dikunci agar dua surat tidak mendapat nomor yang sama. */
  private static function nextSequence(string $key, int $year): int
  {
    $where = ['category' => $key, 'year' => $year];
    DB::table('letter_sequences')->insertOrIgnore($where + ['last_number' => 0]);
    $next = DB::table('letter_sequences')->where($where)->lockForUpdate()->first()->last_number + 1;
    DB::table('letter_sequences')->where($where)->update(['last_number' => $next]);

    return $next;
  }
}
