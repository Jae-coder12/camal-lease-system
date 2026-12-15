<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#102b46">
  <title>@yield('title', 'Dashboard') | Camalaniugan Public Market</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--app-navy:#173b57;--app-green:#176b45;--app-ink:#263746;--app-muted:#687783;--app-border:#e1e8e3;--app-surface:#fff;--app-background:#f3f6f4;--app-shadow:0 2px 10px rgba(23,59,87,.055)}
    body{min-height:100vh;background:var(--app-background);color:var(--app-ink);font-family:var(--font-sans)}
    .app-shell{min-height:100vh}
    .sidebar{position:sticky;top:0;align-self:flex-start;display:flex;flex-direction:column;width:264px;height:100vh;flex:0 0 264px;overflow-x:hidden;overflow-y:auto;background:var(--app-navy);color:#e8eff5;transition:width .18s ease,flex-basis .18s ease}
    .sidebar-brand{display:flex;align-items:center;gap:.8rem;min-height:82px;padding:1.1rem 1.15rem;color:#fff;text-decoration:none;border-bottom:1px solid rgba(255,255,255,.12)}
    .sidebar-brand-logo{display:block;flex:0 0 42px;width:42px;height:42px;border:1px solid rgba(255,255,255,.45);border-radius:50%;background:#fff;object-fit:contain}
    .sidebar-brand-title{font-weight:700;line-height:1.2;white-space:nowrap}.sidebar-brand-title small{display:block;margin-top:.25rem;color:#c0cfda;font-size:.73rem;font-weight:500}
    .sidebar-section{position:relative;margin:1rem 1rem .45rem;padding:.75rem 0 0;border-top:1px solid rgba(255,255,255,.13);color:#a9bdcc;font-size:.66rem;font-weight:750;letter-spacing:.105em;text-transform:uppercase}
    .sidebar-section:first-of-type{margin-top:.65rem;border-top:0}
    .sidebar-nav{padding:0 .65rem}
    .sidebar-link,.sidebar-logout{position:relative;display:flex;align-items:center;gap:.75rem;width:100%;min-height:42px;margin:.18rem 0;padding:.62rem .8rem;border:0;border-radius:7px;background:transparent;color:#d7e2ea;text-align:left;text-decoration:none;font-size:.88rem;font-weight:500;line-height:1.25;transition:background .15s,color .15s}
    .sidebar-link i,.sidebar-logout i{flex:0 0 1.2rem;width:1.2rem;color:#adc0ce;font-size:1rem;text-align:center}
    .sidebar-link:hover,.sidebar-logout:hover{background:rgba(255,255,255,.09);color:#fff}
    .sidebar-link.active{background:#fff;color:var(--app-navy);font-weight:700}
    .sidebar-link.active:before{position:absolute;top:8px;bottom:8px;left:0;width:3px;border-radius:0 3px 3px 0;background:#238351;content:""}
    .sidebar-link.active i{color:var(--app-green)}
    .sidebar-link.active[aria-current="page"]{box-shadow:0 2px 7px rgba(0,0,0,.1)}
    .sidebar-link:focus-visible,.sidebar-logout:focus-visible{outline-color:#f2b824!important}
    .sidebar-spacer{flex:1}
    .sidebar-account{margin:.75rem .65rem 1rem;padding-top:.7rem;border-top:1px solid rgba(255,255,255,.16)}
    .app-main{min-width:0;flex:1}
    .app-topbar{position:sticky;top:0;z-index:5;display:flex;align-items:center;justify-content:space-between;gap:1rem;min-height:70px;padding:.7rem clamp(1rem,3vw,2rem);border-bottom:1px solid var(--app-border);background:rgba(255,255,255,.96);backdrop-filter:blur(12px)}
    .app-page-title{margin:0;color:var(--app-navy);font-size:1.12rem;font-weight:700;letter-spacing:-.01em}
    .app-sidebar-toggle{display:inline-grid;place-items:center;width:38px;height:38px;padding:0;border-color:#d8e1e5;color:var(--app-navy)}
    .app-user{display:flex;align-items:center;gap:.65rem;color:#53687b;font-size:.86rem}
    .app-user-avatar{display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#e7f2eb;color:#176b45;font-weight:700}
    .app-content{width:100%;max-width:1640px;margin:auto;padding:clamp(1rem,3vw,2rem)}
    .card,.dash-panel,.user-panel{border-color:var(--app-border);border-radius:9px;background:var(--app-surface)}
    .card-header{border-bottom-color:var(--app-border);color:var(--app-navy)}
    .card-footer{border-top-color:var(--app-border)}
    .shadow-sm{box-shadow:var(--app-shadow)!important}
    .btn{min-height:40px;border-radius:6px;font-weight:600}
    .btn-sm{min-height:34px}
    .btn-primary{--bs-btn-bg:#173b57;--bs-btn-border-color:#173b57;--bs-btn-hover-bg:#102f49;--bs-btn-hover-border-color:#102f49}
    .btn-success{--bs-btn-bg:#176b45;--bs-btn-border-color:#176b45;--bs-btn-hover-bg:#125737;--bs-btn-hover-border-color:#125737}
    .btn-outline-primary{--bs-btn-color:#173b57;--bs-btn-border-color:#173b57;--bs-btn-hover-bg:#173b57;--bs-btn-hover-border-color:#173b57}
    .form-label{margin-bottom:.4rem;color:#344a5c;font-size:.86rem;font-weight:650}
    .form-label:has(+ .form-control[required])::after,.form-label:has(+ .form-select[required])::after,.form-label:has(+ textarea.form-control[required])::after{color:#a43535;content:" *"}
    .form-control,.form-select{min-height:42px;border-color:#d8e2e5;border-radius:6px;color:var(--app-ink)}
    .form-control::placeholder{color:#8a969d}
    .form-control:focus,.form-select:focus{border-color:#5d9b78;box-shadow:0 0 0 .2rem rgba(23,107,69,.13)}
    .form-control-sm,.form-select-sm{min-height:34px}
    textarea.form-control{min-height:unset}
    .form-text{color:#74818a;font-size:.78rem}
    .form-check-input:checked{border-color:var(--app-green);background-color:var(--app-green)}
    .invalid-feedback,.text-danger{color:#a43535!important}
    .table{--bs-table-color:var(--app-ink);--bs-table-border-color:var(--app-border);margin-bottom:0;font-size:.875rem}
    .table thead th{background:#f6f8f7;color:#526777;font-size:.74rem;font-weight:700;letter-spacing:.045em;text-transform:uppercase;white-space:nowrap}
    .table>:not(caption)>*>*{padding:.76rem .85rem;border-bottom-color:var(--app-border)}
    .table tbody tr:last-child>td{border-bottom:0}
    .table-responsive{border-radius:inherit}
    .app-content .card-body{padding:1.15rem}
    .badge{padding:.42em .68em;font-size:.74em;font-weight:650;letter-spacing:.01em}
    .badge.rounded-pill{border-radius:999px!important}
    .badge.bg-warning,.badge.text-bg-warning{color:#5d470b!important}
    .alert,.modal-content{border-radius:8px}
    .alert{border-width:1px}
    .modal-content{max-height:calc(100vh - 2rem);overflow:hidden;border:1px solid var(--app-border);box-shadow:0 18px 55px rgba(17,42,61,.2)}
    .modal-header{padding:1rem 1.25rem;border-bottom-color:var(--app-border);background:#f8faf9}
    .modal-title{color:var(--app-navy);font-size:1.05rem;font-weight:700}
    .modal-body{overflow-y:auto;padding:1.25rem}
    .modal-footer{gap:.5rem;padding:.9rem 1.25rem;border-top-color:var(--app-border)}
    .btn-close{border-radius:50%}
    .pagination{gap:.2rem}
    .pagination .page-link{min-width:38px;border-color:var(--app-border);border-radius:6px!important;color:var(--app-navy);text-align:center}
    .pagination .page-item.active .page-link{border-color:var(--app-navy);background:var(--app-navy)}
    .pagination .page-item.disabled .page-link{color:#98a3aa}
    .empty-state,.table tbody td[colspan]{color:#74818a;text-align:center}
    .table tbody td[colspan]{padding:1.5rem .85rem;line-height:1.55}
    details>summary{cursor:pointer}
    .sidebar-link:focus-visible,.sidebar-logout:focus-visible{outline-color:#f2b824!important}
    .app-shell.sidebar-collapsed .sidebar{width:78px;flex-basis:78px}
    .app-shell.sidebar-collapsed .sidebar-brand{justify-content:center;padding-inline:.5rem}
    .app-shell.sidebar-collapsed .sidebar-brand-title,.app-shell.sidebar-collapsed .sidebar-section{display:none}
    .app-shell.sidebar-collapsed .sidebar-nav{padding-inline:.55rem}
    .app-shell.sidebar-collapsed .sidebar-link,.app-shell.sidebar-collapsed .sidebar-logout{justify-content:center;gap:0;padding-inline:.3rem;font-size:0}
    .app-shell.sidebar-collapsed .sidebar-link i,.app-shell.sidebar-collapsed .sidebar-logout i{flex-basis:1.2rem;width:1.2rem;font-size:1.05rem}
    .app-shell.sidebar-collapsed .sidebar-account{margin-inline:.4rem}
    .app-shell.sidebar-collapsed .sidebar-link:hover:after,.app-shell.sidebar-collapsed .sidebar-logout:hover:after{position:absolute;z-index:8;left:calc(100% + .55rem);padding:.38rem .55rem;border-radius:5px;background:#102b42;color:#fff;font-size:.78rem;white-space:nowrap;content:attr(title)}
    :focus-visible{outline:3px solid #27845b!important;outline-offset:3px}
    @media(max-width:767.98px){
      .sidebar{position:relative;top:auto;width:100%;height:auto;max-height:calc(100vh - 62px);flex-basis:auto;overflow-y:auto;transition:none}
      .sidebar.collapse:not(.show){display:none}
      .sidebar-brand{min-height:68px;padding:.75rem 1rem}
      .sidebar-section{margin-top:.7rem;padding-top:.6rem}
      .app-shell.sidebar-collapsed .sidebar{width:100%;flex-basis:auto}
      .app-shell.sidebar-collapsed .sidebar-brand{justify-content:flex-start;padding-inline:1rem}
      .app-shell.sidebar-collapsed .sidebar-brand-title,.app-shell.sidebar-collapsed .sidebar-section{display:block}
      .app-shell.sidebar-collapsed .sidebar-nav{padding-inline:.65rem}
      .app-shell.sidebar-collapsed .sidebar-link,.app-shell.sidebar-collapsed .sidebar-logout{justify-content:flex-start;gap:.75rem;padding-inline:.8rem;font-size:.88rem}
      .app-shell.sidebar-collapsed .sidebar-link i,.app-shell.sidebar-collapsed .sidebar-logout i{flex-basis:1.2rem;width:1.2rem;font-size:1rem}
      .app-topbar{min-height:62px}
      .app-content{padding:1rem}
      .app-page-title{font-size:1rem}
      .app-content .card-body{padding:1rem}
      .app-content>.d-flex{align-items:stretch!important}
      .app-content>.d-flex form{flex:1 1 260px;flex-wrap:wrap;max-width:100%}
      .app-content>.d-flex form .form-control,.app-content>.d-flex form .form-select{min-width:0}
      .table-responsive>.table{min-width:640px}
      .modal-dialog{max-width:calc(100vw - 1rem);margin:.5rem}
      .modal-content{max-height:calc(100vh - 1rem)}
      .modal-header,.modal-body{padding:1rem}
      .modal-footer{padding:.75rem 1rem}
    }
    @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition:none!important}}
  </style>
</head>
<body>
  @php
    $u = auth()->user();
    $unreadNotificationCount = $unreadNotifications ?? $u->unreadNotifications()->count();
  @endphp
  <div class="app-shell d-md-flex">
    <aside class="sidebar collapse d-md-flex" id="appSidebar" aria-label="Main navigation">
      <a class="sidebar-brand" href="{{ route('landing') }}">
        <img class="sidebar-brand-logo" src="{{ asset('image/logocamal.jpg') }}" alt="Bayan ng Camalaniugan seal">
        <span class="sidebar-brand-title">Camalaniugan<small>Public Market</small></span>
      </a>
      @if($u->isAdmin())
        <div class="sidebar-section">Workspace</div>
        <nav class="sidebar-nav">
          <a href="{{ route('admin.dashboard') }}" title="Dashboard" aria-label="Dashboard" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
        </nav>
        <div class="sidebar-section">Market management</div>
        <nav class="sidebar-nav">
          <a href="{{ route('buildings.index') }}" title="Building Management" aria-label="Building Management" @if(request()->routeIs('buildings.*')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('buildings.*') ? 'active' : '' }}"><i class="bi bi-buildings"></i><span>Building Management</span></a>
          <a href="{{ route('stalls.index') }}" title="Stall Management" aria-label="Stall Management" @if(request()->routeIs('stalls.*')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('stalls.*') ? 'active' : '' }}"><i class="bi bi-grid-3x3-gap"></i><span>Stall Management</span></a>
          <a href="{{ route('stalls.index') }}#occupants" title="Stall Assignments &amp; Occupants" aria-label="Stall Assignments &amp; Occupants" class="sidebar-link"><i class="bi bi-person-lines-fill"></i><span>Stall Assignments &amp; Occupants</span></a>
          <a href="{{ route('applications.index') }}" title="Applications" aria-label="Applications" @if(request()->routeIs('applications.*')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('applications.*') ? 'active' : '' }}"><i class="bi bi-inbox"></i><span>Applications</span></a>
          <a href="{{ route('payments.index') }}" title="Transactions &amp; Payments" aria-label="Transactions &amp; Payments" @if(request()->routeIs('payments.*')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('payments.*') ? 'active' : '' }}"><i class="bi bi-cash-stack"></i><span>Transactions &amp; Payments</span></a>
          <a href="{{ route('leases.index') }}" title="Lease Contracts" aria-label="Lease Contracts" @if(request()->routeIs('leases.*')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('leases.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text"></i><span>Lease Contracts</span></a>
        </nav>
        <div class="sidebar-section">Administration</div>
        <nav class="sidebar-nav">
          <a href="{{ route('admin.dashboard') }}#reports" title="Reports" aria-label="Reports" class="sidebar-link"><i class="bi bi-bar-chart-line"></i><span>Reports</span></a>
          <a href="{{ route('registrants.index') }}" title="User Management" aria-label="User Management" @if(request()->routeIs('registrants.*')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('registrants.*') ? 'active' : '' }}"><i class="bi bi-people"></i><span>User Management</span></a>
          <a href="{{ route('admin.activity-logs') }}" title="Activity Log" aria-label="Activity Log" @if(request()->routeIs('admin.activity-logs')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('admin.activity-logs') ? 'active' : '' }}"><i class="bi bi-clock-history"></i><span>Activity Log</span></a>
          <a href="{{ route('admin.settings') }}" title="Settings" aria-label="Settings" @if(request()->routeIs('admin.settings')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="bi bi-gear"></i><span>Settings</span></a>
        </nav>
      @else
        <div class="sidebar-section">Applicant portal</div>
        <nav class="sidebar-nav">
          <a href="{{ route('dashboard') }}" title="Dashboard" aria-label="Dashboard" @if(request()->routeIs('dashboard')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
          <a href="{{ route('my.stalls') }}" title="Available Stalls" aria-label="Available Stalls" @if(request()->routeIs('my.stalls')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('my.stalls') ? 'active' : '' }}"><i class="bi bi-grid-3x3-gap"></i><span>Available Stalls</span></a>
          <a href="{{ route('my.applications') }}" title="My Applications" aria-label="My Applications" @if(request()->routeIs('my.applications')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('my.applications') ? 'active' : '' }}"><i class="bi bi-inbox"></i><span>My Applications</span></a>
          <a href="{{ route('my.leases') }}" title="My Leases &amp; Payments" aria-label="My Leases &amp; Payments" @if(request()->routeIs('my.leases')) aria-current="page" @endif class="sidebar-link {{ request()->routeIs('my.leases') ? 'active' : '' }}"><i class="bi bi-file-earmark-text"></i><span>My Leases &amp; Payments</span></a>
        </nav>
      @endif
      <div class="sidebar-spacer"></div>
      <div class="sidebar-account">
        <div class="sidebar-nav">
          <form method="POST" action="{{ route('logout') }}" data-swal-confirm="Sign out?" data-swal-text="You will be signed out of your account." data-swal-confirm-button="Sign out" data-swal-danger="false">@csrf<button class="sidebar-logout" title="Sign out" aria-label="Sign out" type="submit"><i class="bi bi-box-arrow-left"></i><span>Sign out</span></button></form>
        </div>
      </div>
    </aside>
    <div class="app-main">
      <header class="app-topbar">
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-outline-secondary app-sidebar-toggle" id="appSidebarToggle" type="button" aria-controls="appSidebar" aria-expanded="true" aria-label="Collapse navigation"><i class="bi bi-layout-sidebar-inset"></i></button>
          <h1 class="app-page-title">@yield('title')</h1>
        </div>
        <div class="d-flex align-items-center gap-3">
          <a class="btn btn-sm btn-light position-relative" href="{{ ($u->isAdmin() ? route('admin.dashboard') : route('dashboard')) }}#notifications" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            @if($unreadNotificationCount)<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadNotificationCount }}</span>@endif
          </a>
          <a class="app-user text-decoration-none" href="{{ $u->isAdmin() ? route('admin.settings') : route('dashboard').'#profile' }}">
            <span class="app-user-avatar">{{ mb_substr($u->name, 0, 1) }}</span><span class="d-none d-sm-inline">{{ $u->name }}<small class="d-block text-muted">{{ $u->isAdmin() ? 'Administrator' : 'Applicant' }}</small></span>
          </a>
        </div>
      </header>
      <main class="app-content">
        @include('partials.alerts')
        @yield('content')
      </main>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  @stack('scripts')
</body>
</html>
