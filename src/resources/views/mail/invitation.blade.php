<!doctype html>
<html lang="id">

<body style="font-family: Arial, sans-serif; font-size: 15px; line-height: 1.6; color: #12352b;">
  <p>Halo {{ $invitation->name }},</p>
  <p>Anda diundang memakai SIDedes, layanan surat STIKes Kendedes Malang, dengan peran {{ \App\Support\AdminUi::label($invitation->role) }}.</p>
  <p><a href="{{ $link }}" style="display: inline-block; padding: 10px 18px; border-radius: 18px; background: #1f6f54; color: #ffffff; text-decoration: none;">Aktifkan akun</a></p>
  <p>Jika tombol tidak bisa dibuka, salin tautan ini ke browser:<br>{{ $link }}</p>
  <p>Tautan berlaku 7 hari. Abaikan email ini jika Anda tidak mengenal SIDedes.</p>
</body>

</html>
