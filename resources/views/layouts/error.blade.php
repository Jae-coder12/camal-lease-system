<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#173b57">
  <title>@yield('title', 'Request error') | Camalaniugan Public Market</title>
  @vite(['resources/js/app.js'])
  <style>
    :root{color-scheme:light;--error-navy:#173b57;--error-green:#176b45;--error-ink:#263746;--error-muted:#687783;--error-border:#e1e8e3}
    *{box-sizing:border-box}
    body{display:grid;min-height:100vh;margin:0;padding:1.25rem;place-items:center;background:#f3f6f4;color:var(--error-ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}
    .error-card{width:min(100%,520px);padding:clamp(1.5rem,5vw,2.5rem);border:1px solid var(--error-border);border-radius:12px;background:#fff;box-shadow:0 10px 34px rgba(23,59,87,.08);text-align:center}
    .error-mark{display:grid;width:56px;height:56px;margin:0 auto 1.15rem;place-items:center;border-radius:50%;background:#f9eeee;color:#a43535;font-size:1.25rem;font-weight:750}
    .error-brand{display:flex;align-items:center;justify-content:center;gap:.65rem;margin-bottom:1.75rem;color:var(--error-navy);font-size:.9rem;font-weight:700}
    .error-brand img{width:38px;height:38px;border:1px solid var(--error-border);border-radius:50%;object-fit:contain}
    .error-code{margin:0;color:var(--error-green);font-size:.75rem;font-weight:750;letter-spacing:.1em;text-transform:uppercase}
    h1{margin:.45rem 0 .65rem;color:var(--error-navy);font-size:clamp(1.4rem,4vw,1.8rem);font-weight:700}
    .error-description{margin:0 auto 1.5rem;color:var(--error-muted);font-size:.95rem;line-height:1.6}
    .error-actions{display:flex;flex-wrap:wrap;justify-content:center;gap:.65rem}
    .error-actions a{display:inline-flex;min-height:42px;align-items:center;justify-content:center;padding:.6rem 1rem;border:1px solid var(--error-border);border-radius:6px;color:var(--error-navy);font-size:.9rem;font-weight:650;text-decoration:none}
    .error-actions a:first-child{border-color:var(--error-green);background:var(--error-green);color:#fff}
    .error-actions a:hover{filter:brightness(.96)}
    :focus-visible{outline:3px solid #27845b;outline-offset:3px}
  </style>
</head>
<body>
  <main class="error-card">
    <div class="error-brand"><img src="{{ asset('image/logocamal.jpg') }}" alt=""><span>Camalaniugan Public Market</span></div>
    <div class="error-mark" aria-hidden="true">!</div>
    <p class="error-code">@yield('error-code')</p>
    <h1>@yield('error-heading')</h1>
    <p class="error-description">@yield('error-description')</p>
    <nav class="error-actions" aria-label="Error page actions">
      <a href="{{ url('/') }}">Return to market home</a>
      <a href="{{ route('login') }}">Sign in</a>
    </nav>
  </main>
  <div hidden data-swal-flash="error" data-swal-title="@yield('swal-title')" data-swal-message="@yield('swal-message')"></div>
</body>
</html>
