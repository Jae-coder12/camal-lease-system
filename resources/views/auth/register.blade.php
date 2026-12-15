<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Create an applicant account for the Camalaniugan Public Market.">
  <meta name="theme-color" content="#173b57">
  <title>Applicant Registration | Camalaniugan Public Market</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite(['resources/js/app.js'])
  <style>
    :root {
      --municipal-green: #176B45;
      --deep-navy: #173B57;
      --heritage-gold: #F2B824;
      --soft-gray: #F3F6F4;
      --primary-text: #263746;
      --secondary-text: #6B7780;
      --border-color: #E1E8E3
    }

    * {
      box-sizing: border-box
    }

    body {
      min-height: 100vh;
      margin: 0;
      background: var(--soft-gray);
      color: var(--primary-text);
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif
    }

    .site-header {
      background: var(--deep-navy);
      border-top: 5px solid var(--municipal-green)
    }

    .site-header-inner {
      min-height: 76px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem
    }

    .brand {
      display: inline-flex;
      align-items: center;
      gap: .75rem;
      color: #fff;
      font-weight: 700;
      text-decoration: none
    }

    .brand img {
      width: 44px;
      height: 44px;
      border: 1px solid rgb(255 255 255 / 60%);
      border-radius: 50%;
      background: #fff;
      object-fit: contain
    }

    .register-card {
      max-width: 900px;
      margin: 2rem auto;
      padding: clamp(1.25rem, 4vw, 2.75rem);
      border: 1px solid var(--border-color);
      border-radius: 8px;
      background: #fff;
      box-shadow: 0 3px 12px rgb(23 59 87 / 5%)
    }

    .eyebrow {
      color: var(--municipal-green);
      font-size: .82rem;
      font-weight: 700;
      letter-spacing: .05em
    }

    h1 {
      color: var(--deep-navy);
      font-size: clamp(1.5rem, 3vw, 2rem);
      font-weight: 700
    }

    .intro,
    .text-secondary {
      color: var(--secondary-text) !important
    }

    .form-label {
      color: var(--primary-text);
      font-size: .9rem;
      font-weight: 500
    }

    .form-control,
    .form-select {
      min-height: 42px;
      border-color: var(--border-color);
      border-radius: 6px
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--municipal-green);
      box-shadow: 0 0 0 .2rem rgb(23 107 69 / 14%)
    }

    .btn-success {
      border-color: var(--municipal-green);
      background: var(--municipal-green);
      font-weight: 650
    }

    .btn-success:hover {
      border-color: #125737;
      background: #125737
    }

    .text-link {
      color: var(--deep-navy);
      font-weight: 600;
      text-decoration: none
    }

    .text-link:hover {
      color: var(--municipal-green);
      text-decoration: underline
    }

    :focus-visible {
      outline: 3px solid var(--heritage-gold);
      outline-offset: 3px
    }

    @media (max-width: 575.98px) {
      .site-header-inner {
        min-height: 68px
      }

      .brand {
        font-size: .9rem
      }

      .brand img {
        width: 38px;
        height: 38px
      }

      .register-card {
        margin: 1rem auto;
        padding: 1.15rem
      }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="container site-header-inner">
      <a href="{{ route('landing') }}" class="brand">
        <img src="{{ asset('image/logocamal.jpg') }}" alt="Bayan ng Camalaniugan seal">
        <span>Camalaniugan Public Market</span>
      </a>
      <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
    </div>
  </header>

  <main class="container">
    <section class="register-card" aria-labelledby="register-title">
      <div class="mb-4">
        <span class="eyebrow">APPLICANT REGISTRATION</span>
        <h1 id="register-title" class="mt-2 mb-2">Create your account</h1>
        <p class="intro mb-0">Your annual control number is generated after successful registration.</p>
      </div>

      @include('partials.alerts')

      <form method="POST" action="{{ route('register') }}">
        @csrf
        @include('partials.registrant-fields', ['registrant' => null])
        <div class="row g-3 mt-1">
          <div class="col-md-6">
            <label class="form-label" for="email">Email address</label>
            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autocomplete="email">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="username">Username</label>
            <input id="username" name="username" class="form-control" value="{{ old('username') }}" required minlength="3" maxlength="40" autocomplete="username">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
          </div>
        </div>
        <button type="submit" class="btn btn-success btn-lg w-100 mt-4">Register as an applicant</button>
      </form>

      <div class="mt-4 d-flex flex-wrap justify-content-between gap-2">
        <a class="text-link" href="{{ route('login') }}">Already have an account? Login</a>
        <a class="text-link" href="{{ route('landing') }}">Return to home</a>
      </div>
    </section>
  </main>
</body>
</html>
