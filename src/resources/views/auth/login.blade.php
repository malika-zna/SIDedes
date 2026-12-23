<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - Portal</title>
  <style>
    body {
      font-family: system-ui, -apple-system, sans-serif;
      background: #f4f6f9;
      margin: 0;
      display: grid;
      place-items: center;
      min-height: 100vh;
    }

    .card {
      background: #fff;
      padding: 2rem;
      border-radius: 10px;
      width: 100%;
      max-width: 380px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
    }

    h1 {
      margin: 0 0 1.25rem;
      font-size: 1.35rem;
    }

    .field {
      margin-bottom: 1rem;
    }

    label {
      display: block;
      margin-bottom: .35rem;
      font-size: .9rem;
      font-weight: 600;
    }

    input {
      width: 100%;
      box-sizing: border-box;
      padding: .65rem .75rem;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      font-size: .95rem;
    }

    button {
      width: 100%;
      padding: .75rem;
      border: 0;
      border-radius: 6px;
      background: #0f172a;
      color: #fff;
      font-size: .95rem;
      font-weight: 600;
      cursor: pointer;
    }

    .error {
      background: #fef2f2;
      color: #991b1b;
      border: 1px solid #fecaca;
      padding: .65rem .75rem;
      border-radius: 6px;
      margin-bottom: 1rem;
      font-size: .88rem;
    }
  </style>
</head>

<body>
  <main class="card">
    <h1>Masuk ke Portal</h1>

    @if ($errors->any())
      <div class="error">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
      @csrf

      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
          autocomplete="username">
      </div>

      <div class="field">
        <label for="password">Kata Sandi</label>
        <input id="password" name="password" type="password" required maxlength="72" autocomplete="current-password">
      </div>

      <button type="submit">Masuk</button>
    </form>
  </main>
</body>

</html>