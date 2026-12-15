<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#102b46">
  <title>@yield('title') | Camalaniugan Public Market</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  @vite(['resources/js/app.js'])
  <style>
    :root{--portal-navy:#153653;--portal-green:#27845b;--portal-ink:#243447;--portal-muted:#667085}
    *{box-sizing:border-box}
    body{min-height:100vh;margin:0;background:#f4f7fa;color:var(--portal-ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}
    .auth-shell{min-height:100vh;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(420px,.95fr)}
    .auth-visual{position:relative;display:flex;align-items:flex-end;min-height:100vh;padding:clamp(2rem,6vw,5.5rem);color:#fff;background-image:linear-gradient(180deg,rgba(8,28,48,.24),rgba(8,28,48,.87)),url("{{ asset('image/landingbg.jpg') }}");background-size:cover;background-position:center}
    .auth-visual-content{position:relative;max-width:620px}
    .auth-brand{display:flex;align-items:center;gap:.75rem;color:inherit;text-decoration:none}
    .auth-brand-logo{display:block;flex:0 0 48px;width:48px;height:48px;border:1px solid rgba(255,255,255,.75);border-radius:50%;background:#fff;object-fit:contain}
    .auth-brand-name{font-weight:700;line-height:1.2;letter-spacing:.01em}
    .auth-brand-name small{display:block;margin-top:.25rem;font-size:.76rem;font-weight:500;opacity:.8}
    .auth-visual h1{max-width:580px;margin:2.5rem 0 1rem;font-size:clamp(2rem,4vw,3.4rem);font-weight:700;line-height:1.12;letter-spacing:-.025em}
    .auth-visual p{max-width:540px;color:rgba(255,255,255,.82);font-size:1.05rem;line-height:1.75}
    .auth-panel{display:flex;align-items:center;justify-content:center;padding:clamp(1.25rem,5vw,4.5rem);background:#f8fafb}
    .auth-card{width:min(100%,460px);padding:clamp(1.5rem,4vw,2.6rem);border:1px solid #e2e8f0;border-radius:10px;background:#fff;box-shadow:0 8px 26px rgba(21,54,83,.07)}
    .auth-eyebrow{display:inline-flex;align-items:center;gap:.45rem;margin-bottom:.8rem;color:var(--portal-green);font-size:.76rem;font-weight:750;letter-spacing:.09em;text-transform:uppercase}
    .auth-card h2{margin-bottom:.55rem;color:var(--portal-navy);font-size:1.75rem;font-weight:750;letter-spacing:-.025em}
    .auth-description{margin-bottom:1.7rem;color:var(--portal-muted);line-height:1.6}
    .auth-card .form-label{margin-bottom:.45rem;color:#30465a;font-size:.9rem;font-weight:650}
    .auth-card .form-control{min-height:46px;border-color:#e2e8f0;border-radius:6px;padding:.7rem .85rem}
    .auth-card .form-control:focus{border-color:#5ca481;box-shadow:0 0 0 .22rem rgba(25,135,84,.12)}
    .auth-card input[type="password"]::-ms-reveal{display:none}
    .auth-input-icon{position:relative}
    .auth-password-toggle{position:absolute;top:50%;right:.65rem;z-index:3;transform:translateY(-50%);border:0;background:transparent;color:#607487}
    .auth-password-toggle:hover{color:var(--portal-navy)}
    .auth-primary{min-height:47px;border:0;border-radius:6px;background:var(--portal-green);font-weight:650}
    .auth-primary:hover{background:#216e4d}
    .auth-links{display:flex;flex-wrap:wrap;justify-content:space-between;gap:.75rem;margin-top:1.35rem;font-size:.9rem}
    .auth-links a{color:#315c7d;text-decoration:none;font-weight:600}
    .auth-links a:hover{color:var(--portal-green);text-decoration:underline}
    .auth-back-button{display:inline-flex;align-items:center;gap:.4rem;margin-top:1.1rem;padding:.45rem .75rem;border:1px solid var(--portal-navy);border-radius:6px;background:#fff;color:var(--portal-navy);font-size:.875rem;font-weight:600;text-decoration:none}
    .auth-back-button:hover{background:var(--portal-navy);color:#fff}
    .auth-alert{border-radius:10px;font-size:.9rem}
    .auth-footer{margin-top:1.5rem;color:#8493a1;font-size:.78rem;text-align:center}
    :focus-visible{outline:3px solid #27845b!important;outline-offset:3px}
    @media(max-width:900px){.auth-shell{grid-template-columns:1fr}.auth-visual{min-height:260px;align-items:flex-start;padding:1.5rem 1.25rem;background-position:center 45%}.auth-visual h1{margin:2rem 0 .55rem;font-size:clamp(1.75rem,6vw,2.55rem)}.auth-visual p{margin-bottom:0;font-size:.92rem}.auth-panel{padding:1.5rem 1rem 2rem}.auth-card{max-width:520px}}
    @media(max-width:480px){.auth-visual{min-height:225px}.auth-visual h1{margin-top:1.35rem}.auth-visual p{font-size:.85rem}.auth-panel{align-items:flex-start}.auth-card{padding:1.35rem;border-radius:17px}}
    @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition:none!important}}
  </style>
</head>
<body>
  <div class="auth-shell">
    <aside class="auth-visual">
      <div class="auth-visual-content">
        <a href="{{ route('landing') }}" class="auth-brand" aria-label="Camalaniugan Public Market home">
          <img class="auth-brand-logo" src="{{ asset('image/logocamal.jpg') }}" alt="Bayan ng Camalaniugan seal">
          <span class="auth-brand-name">Municipality of Camalaniugan<small>Public Market Management</small></span>
        </a>
        <h1>Camalaniugan Public Market</h1>
        <p>Sign in to manage stall applications, lease information, and rental records.</p>
      </div>
    </aside>
    <main class="auth-panel">
      <section class="auth-card" aria-labelledby="auth-title">
        <div class="auth-eyebrow">@yield('eyebrow','Secure portal')</div>
        <h2 id="auth-title">@yield('heading')</h2>
        <p class="auth-description">@yield('description')</p>
        @if(session('status'))
          <div class="alert alert-success auth-alert" role="status" data-swal-flash="info">{{ session('status') }}</div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger auth-alert" role="alert" data-swal-validation>
            <ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
          </div>
        @endif
        @yield('form')
        @yield('links')
        <div class="auth-footer">Municipality of Camalaniugan · Public Market</div>
      </section>
    </main>
  </div>
  <script>
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
      button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        button.setAttribute('aria-label', showing ? 'Hide password' : 'Show password');
        button.innerHTML = showing ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
      });
    });
  </script>
</body>
</html>
