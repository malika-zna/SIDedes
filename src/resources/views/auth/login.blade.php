<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - SIDedes</title>
  <style>
    :root {
      --bg: #ECECEE;
      --surface: #FFFFFF;
      --surface-footer: #F7F7F8;
      --text: #2B2B34;
      --muted: #5F5F6F;
      --accent: #385918;
      --accent-hover: #2d4813;
      --border: rgba(0, 0, 0, 0.11);
      --error-bg: #FEF2F2;
      --error-text: #991B1B;
      --error-border: #FECACA;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      background: var(--bg);
      color: var(--text);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px 16px;
    }

    .page-shell {
      width: 100%;
      max-width: 400px;
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .card {
      background: var(--surface);
      border-radius: 12px;
      overflow: hidden;
      box-shadow:
        0 0 0 1px rgba(0, 0, 0, 0.07),
        0 15px 35px -5px rgba(0, 0, 0, 0.20),
        0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .card-body {
      padding: 32px 40px;
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .brand-header {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
      text-align: center;
    }

    .brand-name {
      font-size: 16px;
      font-weight: 700;
      line-height: 22.59px;
      color: var(--text);
      margin: 0;
    }

    .title {
      margin: 0 0 4px;
      font-size: 16px;
      font-weight: 500;
      line-height: 22.59px;
      color: var(--text);
    }

    .subtitle {
      margin: 0;
      font-size: 14px;
      font-weight: 400;
      line-height: 19.38px;
      color: var(--muted);
    }

    .providers {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 8px;
    }

    .provider-btn {
      height: 34px;
      border: 0;
      border-radius: 6px;
      background: var(--surface);
      color: var(--text);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow:
        0 1px 0 rgba(0, 0, 0, 0.02),
        0 2px 3px -1px rgba(0, 0, 0, 0.08),
        0 0 0 1px rgba(0, 0, 0, 0.07);
      transition: background-color 0.15s ease, transform 0.05s ease;
    }

    .provider-btn:hover {
      background: #F9FAFB;
    }

    .provider-btn:active {
      transform: translateY(1px);
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      color: var(--muted);
      font-size: 14px;
      line-height: 19.38px;
    }

    .divider::before,
    .divider::after {
      content: "";
      flex: 1;
      height: 1px;
      background: rgba(0, 0, 0, 0.07);
    }

    .error {
      background: var(--error-bg);
      color: var(--error-text);
      border: 1px solid var(--error-border);
      padding: 10px 12px;
      border-radius: 6px;
      font-size: 13.5px;
      line-height: 1.4;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    label {
      font-size: 14px;
      font-weight: 500;
      line-height: 19.38px;
      color: var(--text);
    }

    input {
      width: 100%;
      height: 36px;
      padding: 7px 12px;
      border: 0;
      border-radius: 6px;
      background: var(--surface);
      color: var(--text);
      font-family: inherit;
      font-size: 14px;
      box-shadow:
        0 0 1px rgba(0, 0, 0, 0.07),
        0 0 0 1px var(--border);
      outline: none;
    }

    input::placeholder {
      color: var(--muted);
    }

    input:focus {
      box-shadow:
        0 0 0 1px var(--accent),
        0 0 0 3px rgba(56, 89, 24, 0.16);
    }

    .submit-btn {
      margin-top: 8px;
      width: 100%;
      height: 36px;
      border: 0;
      border-radius: 6px;
      background: var(--accent);
      color: #FFFFFF;
      font-family: inherit;
      font-size: 14px;
      font-weight: 500;
      line-height: 19.38px;
      cursor: pointer;
      box-shadow:
        0 1px 1px rgba(0, 0, 0, 0.24),
        0 2px 3px rgba(34, 42, 53, 0.20),
        inset 0 1px 1px rgba(255, 255, 255, 0.07),
        0 0 0 1px var(--accent);
      transition: background-color 0.15s ease;
    }

    .submit-btn:hover {
      background: var(--accent-hover);
    }

    .card-footer {
      background: var(--surface-footer);
      border-top: 1px solid rgba(0, 0, 0, 0.06);
      padding: 16px 32px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 4px;
      font-size: 14px;
      line-height: 19.38px;
    }

    .card-footer span {
      color: var(--muted);
    }

    .card-footer a {
      color: var(--accent);
      font-weight: 500;
      text-decoration: none;
    }

    .card-footer a:hover {
      text-decoration: underline;
    }

    .page-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      font-size: 14px;
      line-height: 20px;
      color: var(--muted);
    }

    .footer-links {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .footer-links a {
      color: var(--muted);
      text-decoration: none;
    }

    .footer-links a:hover {
      color: var(--text);
    }

    .dot {
      width: 3px;
      height: 3px;
      border-radius: 999px;
      background: var(--muted);
    }

    @media (max-width: 440px) {
      .card-body {
        padding: 28px 24px;
      }
    }
  </style>
</head>

<body>
  <div class="page-shell">
    <main class="card">
      <div class="card-body">
        <div class="brand-header">
          <p class="brand-name">SIDedes</p>
          <div>
            <h1 class="title">Masuk ke SIDedes</h1>
            <p class="subtitle">Selamat datang! Masuk untuk melanjutkan</p>
          </div>
        </div>

        {{-- Tombol SSO opsional: aktifkan/hubungkan ke route OAuth jika sudah ada --}}
        <!-- <div class="providers" aria-label="Masuk dengan penyedia lain">
          <button type="button" class="provider-btn" title="Google" aria-label="Masuk dengan Google">G</button>
          <button type="button" class="provider-btn" title="GitHub" aria-label="Masuk dengan GitHub">GH</button>
          <button type="button" class="provider-btn" title="Apple" aria-label="Masuk dengan Apple">A</button>
          <button type="button" class="provider-btn" title="SSO" aria-label="Masuk dengan SSO">ID</button>
        </div>

        <div class="divider">atau</div> -->

        @if ($errors->any())
          <div class="error" role="alert">
            {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
          @csrf

          <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Masukkan alamat email"
              required autofocus autocomplete="username">
          </div>

          <div class="field">
            <label for="password">Kata Sandi</label>
            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" required
              maxlength="72" autocomplete="current-password">
          </div>

          <button type="submit" class="submit-btn">Lanjut</button>
        </form>
      </div>

      <div class="card-footer">
        <span>Belum punya akun?</span>
        @if (Route::has('register'))
          <a href="{{ route('register') }}">Daftar</a>
        @else
          <a href="#">Daftar</a>
        @endif
      </div>
    </main>

    <footer class="page-footer">
      <span>© 2026 SIDedes</span>
      <div class="footer-links">
        <a href="#">Support</a>
        <span class="dot" aria-hidden="true"></span>
        <a href="#">Privacy</a>
        <span class="dot" aria-hidden="true"></span>
        <a href="#">Terms</a>
      </div>
    </footer>
  </div>
</body>

</html>