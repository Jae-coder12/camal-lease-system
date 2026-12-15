<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Browse public market stalls and apply online with the Municipality of Camalaniugan.">
  <title>Camalaniugan Public Market | Stall &amp; Rental Management</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --municipal-green: #176B45;
      --deep-navy: #173B57;
      --heritage-gold: #F2B824;
      --white: #FFFFFF;
      --soft-gray: #F3F6F4;
      --primary-text: #263746;
      --secondary-text: #6B7780;
      --border-color: #E1E8E3;
      --navy-secondary: #2A5875;
      --navy-tint: #EDF3F7;
      --green-tint: #EAF4EE;
      --green-border: #B8D0C2;
      --blue-tint: #EDF4F7;
      --status-red: #B54747;
      --status-red-tint: #F9EEEE;
      --status-muted: #778596;
      --status-muted-tint: #E6EBE8;
      --status-muted-ink: #46545D;
      --pending-ink: #5E480A;
      --pending-tint: #FFF1C2;
      --gold-ink: #8A6508;
      --gold-tint: #FFF6D8;
      --navy: var(--deep-navy);
      --green: var(--municipal-green);
      --ink: var(--primary-text);
      --muted: var(--secondary-text);
      --border: var(--border-color);
      --page: var(--soft-gray)
    }

    body {
      background: var(--page);
      color: var(--ink)
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 76px
    }

    .navbar {
      position: sticky;
      top: 0;
      z-index: 10;
      background: var(--navy);
      padding-block: .65rem
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      gap: .65rem;
      color: var(--white);
      font-size: .96rem;
      line-height: 1.15
    }

    .brand-logo {
      display: block;
      flex: 0 0 44px;
      width: 44px;
      height: 44px;
      border: 1px solid rgb(255 255 255 / 55%);
      border-radius: 50%;
      background: var(--white);
      object-fit: contain
    }

    .navbar-brand small {
      margin-top: .2rem;
      color: rgb(255 255 255 / 82%);
      font-size: .75rem
    }

    .hero {
      position: relative;
      display: flex;
      align-items: center;
      min-height: min(760px, 85vh);
      min-height: min(760px, 85svh);
      padding: 7rem 0 5.5rem;
      color: var(--white);
      background-color: var(--navy);
      background-image: linear-gradient(90deg, rgb(23 59 87 / 74%) 0%, rgb(23 59 87 / 52%) 48%, rgb(23 59 87 / 12%) 100%),
        url("{{ asset('image/landingbg.jpg') }}");
      background-size: cover;
      background-position: 55% center;
      background-repeat: no-repeat
    }

    .hero-copy {
      max-width: 650px;
      padding: 0
    }

    .hero h1 {
      max-width: 650px;
      font-size: clamp(2.25rem, 5vw, 4rem);
      line-height: 1.08;
      letter-spacing: -.025em
    }

    .hero-copy > .small {
      color: var(--heritage-gold);
      letter-spacing: .09em
    }

    .hero p {
      max-width: 640px;
      color: var(--white);
      line-height: 1.65
    }

    .hero .btn {
      min-height: 48px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding-inline: 1.25rem;
      font-weight: 650;
      transition: background-color .15s, border-color .15s, color .15s, transform .15s
    }

    .hero .btn:hover {
      transform: translateY(-1px)
    }

    .btn-success {
      border-color: var(--municipal-green);
      background-color: var(--municipal-green)
    }

    .btn-success:hover,
    .btn-success:focus {
      border-color: #125737;
      background-color: #125737
    }

    .btn-outline-light:hover {
      border-color: var(--white);
      background-color: var(--white);
      color: var(--deep-navy)
    }

    .btn-outline-secondary {
      --bs-btn-color: var(--deep-navy);
      --bs-btn-border-color: var(--deep-navy);
      --bs-btn-hover-color: var(--white);
      --bs-btn-hover-bg: var(--deep-navy);
      --bs-btn-hover-border-color: var(--deep-navy);
      --bs-btn-active-color: var(--white);
      --bs-btn-active-bg: var(--deep-navy);
      --bs-btn-active-border-color: var(--deep-navy)
    }

    .text-success {
      color: var(--municipal-green) !important
    }

    .text-secondary {
      color: var(--secondary-text) !important
    }

    .section-pad h2,
    .section-pad h3 {
      color: var(--deep-navy)
    }

    .stat-card,
    .surface {
      border: 1px solid var(--border);
      border-radius: 8px;
      background: var(--white);
    }

    .surface {
      box-shadow: 0 2px 8px rgb(23 59 87 / 5%)
    }

    .stat-card {
      --stat-accent: var(--deep-navy);
      --stat-tint: var(--navy-tint);
      display: flex;
      align-items: center;
      gap: .8rem;
      height: 100%;
      min-height: 120px;
      padding: 1rem;
      border-left: 3px solid var(--stat-accent);
      box-shadow: 0 4px 14px rgb(23 59 87 / 8%)
    }

    .stat-card--blue {
      --stat-accent: var(--navy-secondary);
      --stat-tint: var(--blue-tint)
    }

    .stat-card--green {
      --stat-accent: var(--municipal-green);
      --stat-tint: var(--green-tint)
    }

    .stat-card--red {
      --stat-accent: var(--status-red);
      --stat-tint: var(--status-red-tint)
    }

    .stat-card--gold {
      --stat-accent: var(--gold-ink);
      --stat-tint: var(--gold-tint)
    }

    .stat-icon {
      display: grid;
      flex: 0 0 38px;
      width: 38px;
      height: 38px;
      place-items: center;
      border-radius: 50%;
      background: var(--stat-tint);
      color: var(--stat-accent);
      font-size: 1rem
    }

    .stat-copy {
      min-width: 0
    }

    .stat-card strong {
      display: block;
      margin-bottom: .25rem;
      color: var(--stat-accent);
      font-size: clamp(1.75rem, 2.1vw, 2.15rem);
      font-weight: 700;
      line-height: 1.1;
      font-variant-numeric: tabular-nums
    }

    .stat-card .small {
      color: var(--secondary-text) !important;
      line-height: 1.25
    }

    .stall-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
      gap: .75rem
    }

    .stall-tile {
      min-height: 132px;
      border: 1px solid var(--border);
      border-left: 4px solid var(--status-muted);
      border-radius: 7px;
      padding: .8rem;
      text-align: left;
      color: var(--ink);
      background: var(--white);
      transition: border-color .15s, background-color .15s
    }

    .stall-tile:hover {
      border-color: var(--green-border);
      background: var(--green-tint)
    }

    .stall-available { border-left-color: var(--municipal-green) }
    .stall-occupied { border-left-color: var(--status-red) }
    .stall-pending { border-left-color: var(--gold-ink) }
    .stall-inactive { border-left-color: var(--status-muted) }

    .feature-item {
      border: 1px solid var(--border);
      border-top: 3px solid var(--municipal-green);
      border-radius: 8px;
      background: var(--white);
      transition: border-color .15s, box-shadow .15s
    }

    .feature-item:hover {
      border-color: var(--green-border);
      border-top-color: var(--municipal-green);
      box-shadow: 0 4px 14px rgb(23 59 87 / 6%)
    }

    .section-eyebrow {
      color: var(--municipal-green);
      font-size: .82rem;
      font-weight: 700;
      letter-spacing: .04em
    }

    .section-about {
      background: var(--soft-gray)
    }

    .section-soft {
      background: var(--soft-gray)
    }

    .status-badge {
      display: inline-block;
      border-radius: 4px;
      padding: .38rem .55rem;
      font-size: .78rem;
      font-weight: 650;
      line-height: 1.1
    }

    .status-available { background: var(--municipal-green); color: var(--white) }
    .status-occupied { background: var(--status-red); color: var(--white) }
    .status-pending { background: var(--pending-tint); color: var(--pending-ink) }
    .status-inactive { background: var(--status-muted-tint); color: var(--status-muted-ink) }

    .statistics-section {
      position: relative;
      z-index: 1;
      margin-top: -36px
    }

    .step-number {
      display: inline-grid;
      width: 2rem;
      height: 2rem;
      place-items: center;
      border: 1px solid var(--green-border);
      border-radius: 50%;
      color: var(--municipal-green);
      font-size: .82rem;
      font-weight: 700
    }

    .faq-accordion .accordion-button:not(.collapsed) {
      background: var(--green-tint);
      color: var(--deep-navy);
      box-shadow: none
    }

    .faq-accordion .accordion-item {
      border-color: var(--border)
    }

    .faq-accordion .accordion-button {
      padding: 1rem 1.15rem;
      color: var(--ink);
      font-weight: 600
    }

    .filter-empty[hidden] {
      display: none !important
    }

    .section-pad {
      padding: clamp(2.75rem, 5vw, 4.25rem) 0;
      scroll-margin-top: 76px
    }

    .form-control,
    .form-select {
      min-height: 44px;
      border-color: var(--border);
      border-radius: 6px
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--municipal-green);
      box-shadow: 0 0 0 .2rem rgb(23 107 69 / 14%)
    }

    .badge.text-bg-light {
      border: 1px solid var(--border-color);
      background: var(--soft-gray) !important;
      color: var(--primary-text) !important
    }

    .btn {
      border-radius: 6px;
      font-weight: 600
    }

    .contact-detail a {
      color: var(--municipal-green);
      font-weight: 600;
      text-decoration: none
    }

    .contact-detail a:hover {
      color: #125737;
      text-decoration: underline
    }

    .navbar-nav .nav-link {
      padding-inline: .55rem;
      color: var(--white);
      font-size: .88rem;
      white-space: nowrap
    }

    .navbar .navbar-nav .nav-link.active {
      color: var(--white);
      font-weight: 650;
      border-bottom: 2px solid var(--municipal-green) !important
    }

    .navbar-account-actions {
      display: flex;
      align-items: center;
      gap: .45rem;
      margin-left: .8rem;
      padding-left: .9rem;
      border-left: 1px solid rgb(255 255 255 / 20%)
    }

    .navbar-account-actions .nav-link {
      color: var(--white)
    }

    .contact-detail {
      overflow-wrap: anywhere
    }

    .contact-trap {
      position: absolute;
      left: -10000px;
      width: 1px;
      height: 1px;
      overflow: hidden
    }

    .site-footer {
      background: var(--navy);
      color: var(--white)
    }

    .site-footer .footer-title {
      color: var(--white);
      font-weight: 700
    }

    .site-footer a {
      color: var(--white);
      text-decoration: none
    }

    .site-footer a:hover {
      color: var(--heritage-gold);
      text-decoration: underline
    }

    .site-footer hr {
      border-color: var(--heritage-gold) !important
    }

    @media (prefers-reduced-motion: reduce) {
      html {
        scroll-behavior: auto
      }
    }

    @media (max-width: 1399.98px) {
      .navbar .navbar-collapse {
        margin-top: .75rem;
        padding: .75rem 1rem;
        border-top: 1px solid rgb(255 255 255 / 16%);
        background: var(--navy)
      }

      .hero {
        min-height: 690px;
        background-position: 57% center
      }

      .navbar-nav {
        align-items: stretch !important;
        gap: .15rem !important
      }

      .navbar-account-actions {
        align-items: stretch;
        flex-direction: column;
        margin: .75rem 0 0;
        padding: .75rem 0 0;
        border-top: 1px solid rgb(255 255 255 / 16%);
        border-left: 0
      }

      .navbar-account-actions .nav-link {
        padding: .5rem .55rem
      }

      .navbar-account-actions .btn {
        display: inline-block;
        width: 100%;
        margin: .15rem 0
      }
    }

    @media (max-width: 575.98px) {
      .hero {
        min-height: 640px;
        padding: 6rem 0 4.5rem;
        background-position: 62% center
      }

      .hero-copy {
        padding-right: .25rem
      }

      .hero h1 {
        font-size: clamp(2.1rem, 8.5vw, 2.8rem)
      }

      .stat-card {
        align-items: flex-start;
        flex-direction: column;
        gap: .5rem;
        min-height: 132px;
        padding: .85rem
      }

      .stat-icon {
        flex-basis: 32px;
        width: 32px;
        height: 32px
      }

      .stat-card strong {
        font-size: 1.7rem
      }

      .statistics-section {
        margin-top: -24px
      }
    }

    :focus-visible {
      outline: 3px solid var(--heritage-gold) !important;
      outline-offset: 3px
    }

    .modal-content {
      overflow: hidden;
      border: 1px solid var(--border);
      border-radius: 9px;
      box-shadow: 0 18px 55px rgb(17 42 61 / 20%)
    }

    .modal-header {
      padding: 1rem 1.25rem;
      border-bottom-color: var(--border);
      background: #f8faf9
    }

    .modal-title {
      color: var(--navy);
      font-size: 1.05rem;
      font-weight: 700
    }

    .modal-body {
      padding: 1.25rem
    }

    .modal-footer {
      gap: .5rem;
      padding: .9rem 1.25rem;
      border-top-color: var(--border)
    }

    @media (max-width: 575.98px) {
      .modal-dialog {
        max-width: calc(100vw - 1rem);
        margin: .5rem
      }

      .modal-header,
      .modal-body {
        padding: 1rem
      }

      .modal-footer {
        padding: .75rem 1rem
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .hero .btn,
      .feature-item {
        transition: none
      }

      .hero .btn:hover {
        transform: none
      }
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-xxl navbar-dark sticky-top" aria-label="Public site navigation">
    <div class="container"><a class="navbar-brand" href="#home"><img class="brand-logo" src="{{ asset('image/logocamal.jpg') }}" alt="Bayan ng Camalaniugan seal"><span>Camalaniugan <small class="d-block fw-normal">Public Market</small></span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#public-nav" aria-controls="public-nav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="public-nav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#buildings">Market Stalls</a></li>
          <li class="nav-item"><a class="nav-link" href="#how-to-apply">How to Apply</a></li>
          <li class="nav-item"><a class="nav-link" href="#faqs">FAQs</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
        <div class="navbar-account-actions">
          @auth
            <a class="btn btn-light btn-sm" href="{{ route('dashboard') }}">My Dashboard</a>
          @else
            <a class="nav-link" href="{{ route('login') }}" aria-label="Applicant Login">Login</a>
            <a class="btn btn-success btn-sm" href="{{ route('register.form') }}">Register</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <header class="hero" id="home">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8 hero-copy">
          <div class="small fw-semibold text-uppercase mb-3">Municipality of Camalaniugan</div>
          <h1 class="display-5 fw-bold">A Clearer Way to Find Your Place in the Market.</h1>
          <p class="lead mt-3">Browse official stall records, check individual rental rates, and submit an application through the municipal market office.</p>
          <div class="d-flex flex-wrap gap-2 mt-2">
            <a href="#buildings" class="btn btn-success btn-lg">Explore Market Stalls</a>
            @guest<a href="{{ route('admin.login') }}" class="btn btn-outline-light btn-lg" aria-label="Admin Login">Login</a>@endguest
          </div>
        </div>
      </div>
    </div>
  </header>

  <section class="container statistics-section" aria-label="Market statistics">
    <div class="row g-3">
      @foreach([
        ['Total Buildings', $stats['buildings'] ?? 0, 'bi-buildings', 'navy'],
        ['Total Recorded Stalls', $stats['total'] ?? 0, 'bi-grid-3x3-gap', 'blue'],
        ['Available Stalls', $stats['available'] ?? 0, 'bi-check-circle', 'green'],
        ['Occupied Stalls', $stats['occupied'] ?? 0, 'bi-shop', 'red'],
        ['Pending Applications', $stats['pending'] ?? 0, 'bi-hourglass-split', 'gold'],
      ] as [$label,$value,$icon,$tone])
      <div class="col-6 col-md-4 col-xl">
        <div class="stat-card stat-card--{{ $tone }}">
          <span class="stat-icon" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
          <div class="stat-copy">
            <strong>{{ number_format((int) $value) }}</strong>
            <div class="small">{{ $label }}</div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </section>

  <section id="about" class="section-pad section-about">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-7"><span class="section-eyebrow">ABOUT THE PUBLIC MARKET</span>
          <h2 class="fw-bold mt-2">Local trade, supported by transparent records.</h2>
          <p class="text-secondary">This public page provides a convenient way to view the Camalaniugan Public Market information entered by its administrators. Applicants can review listed stall details, submit an application online, and follow its status through their account.</p>
          <p class="text-secondary">Market staff can maintain building and stall records, review applications, manage lease information, and record rental payments. Stall availability and rental rates shown here are based on current system records and remain subject to administrative review.</p>
        </div>
        <div class="col-lg-5">
          <div class="surface p-4">
            <h5 class="fw-bold">Stall status guide</h5>
            <div class="d-flex gap-2 flex-wrap mt-3"><span class="status-badge status-available">Available</span><span class="status-badge status-occupied">Occupied</span><span class="status-badge status-pending">Pending</span><span class="status-badge status-inactive">Verify / Inactive</span></div>
            <p class="small text-secondary mt-3 mb-0">Records marked for verification are not available for application until confirmed by market staff. Reference-photo highlighting is not used to determine occupancy.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="features" class="section-pad bg-white">
    <div class="container">
      <div class="text-center mb-4">
        <span class="section-eyebrow">SYSTEM SERVICES</span>
        <h2 class="fw-bold mt-2">Market services in one place</h2>
        <p class="text-secondary mx-auto mb-0" style="max-width:680px">Tools currently available to applicants and authorized market administrators.</p>
      </div>
      <div class="row g-3">
        @foreach([
          ['Building and Stall Management','Administrators maintain market buildings, stall details, rental rates, and availability.'],
          ['Online Stall Applications','Registered applicants can submit a stall application and optional supporting document.'],
          ['Application Status Tracking','Applicants can review application progress, decisions, and recorded remarks in their account.'],
          ['Lease Management','Authorized administrators create and manage lease contracts and preserve lease history.'],
          ['Rental Payment Monitoring','Authorized staff record payments and review pending transactions.'],
          ['Payment History','Applicants can review recorded payments and access receipts for transactions marked as paid.'],
        ] as [$title,$text])
        <div class="col-sm-6 col-lg-4">
          <article class="feature-item p-4 h-100">
            <h3 class="h6 fw-bold">{{ $title }}</h3>
            <p class="small text-secondary mb-0">{{ $text }}</p>
          </article>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <section id="buildings" class="section-pad section-soft">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div><span class="text-success fw-semibold">MARKET BUILDINGS</span>
          <h2 class="fw-bold mt-2 mb-0">Browse the stall map</h2>
        </div><span class="text-secondary small">Select a stall to see its record and rental rate.</span>
      </div>
      @if($buildings->flatMap->stalls->isEmpty())
      <div class="surface p-4 text-center">
        <i class="bi bi-shop-window fs-2 text-secondary" aria-hidden="true"></i>
        <p class="mb-0 mt-2 text-secondary">No market stalls have been listed yet. Please check again later.</p>
      </div>
      @else
      <div class="row g-2 align-items-end mb-4">
        <div class="col-sm-6 col-lg-4">
          <label class="form-label fw-semibold" for="building-filter">Building</label>
          <select id="building-filter" class="form-select">
            @foreach($buildings as $building)
            <option value="{{ $building->code }}" @selected($selectedBuilding ? $selectedBuilding === $building->code : $loop->first)>{{ $building->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-sm-6 col-lg-4">
          <label class="form-label fw-semibold" for="availability-filter">Availability</label>
          <select id="availability-filter" class="form-select">
            <option value="">All statuses</option>
            <option value="available">Available</option>
            <option value="pending">Application pending</option>
            <option value="occupied">Fully occupied</option>
            <option value="inactive">Inactive</option>
            <option value="verification">Verification required</option>
          </select>
        </div>
        <div class="col-sm-6 col-lg-4">
          <label class="form-label fw-semibold" for="category-filter">Stall type or category</label>
          <select id="category-filter" class="form-select">
            <option value="">All categories</option>
            @foreach($buildings->flatMap->stalls->pluck('stall_type')->filter()->unique()->sort() as $category)
            <option value="{{ \Illuminate\Support\Str::lower($category) }}">{{ $category }}</option>
            @endforeach
          </select>
        </div>
      </div>
      @foreach($buildings as $index => $building)
      @if($selectedBuilding ? $selectedBuilding === $building->code : $index === 0)
      <div class="surface p-3 p-md-4">
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
          <div>
            <h3 class="h5 fw-bold mb-1">{{ $building->name }}</h3><span class="text-secondary small">{{ $building->description }}</span>
          </div><span class="badge text-bg-light align-self-start">{{ $building->stalls->count() }} recorded stalls</span>
        </div>
        @if($building->stalls->isEmpty())
        <p class="text-secondary mb-0">No market stalls have been listed yet. Please check again later.</p>
        @else
        <div class="stall-grid">
          @foreach($building->stalls as $stall)
          @php
          $status = $stall->availabilityStatus();
          $statusLabel = ['available' => 'Available', 'occupied' => 'Fully occupied', 'pending' => 'Application pending', 'inactive' => 'Inactive', 'verification' => 'Verification required'][$status];
          $suffix = $stall->payment_frequency === 'daily' ? '/day' : '/month';
          $tileStatus = in_array($status, ['inactive', 'verification'], true) ? 'inactive' : $status;
          $applyAllowed = $stall->canReceiveApplication() && (!auth()->check() || auth()->user()->isApplicant());
          @endphp
          <button type="button" class="stall-tile stall-{{ $tileStatus }}" data-bs-toggle="modal" data-bs-target="#stallModal"
            data-number="{{ $stall->stall_number }}" data-building="{{ $building->name }}" data-type="{{ $stall->stall_type ?? 'Not specified' }}"
            data-location="{{ $stall->location ?? 'Not specified' }}" data-rate="₱{{ number_format((float) ($stall->rental_rate ?? $stall->monthly_rate), 2) }}{{ $suffix }}"
            data-status="{{ $status }}" data-status-label="{{ $statusLabel }}" data-capacity="{{ $stall->remainingCapacity() }}" data-apply="{{ $applyAllowed ? 'yes' : 'no' }}"
            data-apply-url="{{ route('my.stalls', ['stall' => $stall->id]) }}#stall-{{ $stall->id }}" data-category="{{ \Illuminate\Support\Str::lower($stall->stall_type ?? '') }}">
            <span class="d-block fw-bold">Stall {{ $stall->stall_number }}</span>
            <span class="small d-block text-truncate">{{ $stall->stall_type ?? 'Market stall' }}</span>
            <span class="small d-block">₱{{ number_format((float) ($stall->rental_rate ?? $stall->monthly_rate), 2) }}{{ $suffix }}</span>
            <span class="small d-block mt-1">{{ $statusLabel }}</span>
            <span class="small fw-semibold d-block mt-2 text-success">View Details</span>
          </button>
          @endforeach
        </div>
        @endif
      </div>
      @endif
      @endforeach
      <div id="stall-filter-empty" class="surface text-center p-4 mt-3 text-secondary filter-empty" hidden>No stalls match the selected filters.</div>
      @endif
    </div>
  </section>

  <section id="rental-information" class="section-pad bg-white">
    <div class="container">
      <div class="row g-4 align-items-start">
        <div class="col-lg-5">
          <span class="text-success fw-semibold">RENTAL INFORMATION</span>
          <h2 class="fw-bold mt-2">Rates and lease records</h2>
          <p class="text-secondary">The figures below come from active stall records entered by administrators. Confirm current terms with the Market Office before making decisions.</p>
          @php
            $rentalRecords = $buildings->flatMap->stalls
              ->filter(fn ($stall) => $stall->rental_rate !== null || $stall->monthly_rate !== null)
              ->map(fn ($stall) => [
                'frequency' => $stall->payment_frequency ?: 'monthly',
                'amount' => $stall->rental_rate ?? $stall->monthly_rate,
              ])
              ->unique(fn ($record) => $record['frequency'].'-'.$record['amount'])
              ->sortBy(fn ($record) => $record['frequency'].'-'.$record['amount'])
              ->groupBy('frequency');
          @endphp
          <div class="surface p-4">
            <h3 class="h6 fw-bold">Rental frequencies and rates currently recorded</h3>
            @forelse($rentalRecords as $frequency => $records)
              <div class="mt-3"><strong>{{ str($frequency)->replace('_',' ')->title() }}</strong>
                <div class="small text-secondary mt-1">₱{{ $records->pluck('amount')->map(fn ($amount) => number_format((float) $amount, 2))->join(', ₱') }} / {{ $frequency === 'daily' ? 'day' : 'month' }}</div>
              </div>
            @empty
              <p class="small text-secondary mb-0 mt-2">No rental rates have been entered yet.</p>
            @endforelse
          </div>
        </div>
        <div class="col-lg-7">
          <div class="row g-3">
            <div class="col-md-6"><article class="surface p-4 h-100"><h3 class="h6 fw-bold">Payment procedure</h3><p class="small text-secondary mb-0">Payments are made in person at the Market Office and recorded by authorized staff. The system does not accept or process online payments.</p></article></div>
            <div class="col-md-6"><article class="surface p-4 h-100"><h3 class="h6 fw-bold">Lease information</h3><p class="small text-secondary mb-0">When an application is approved, staff can generate a lease contract. Applicants can view their lease documents from their account.</p></article></div>
            <div class="col-md-6"><article class="surface p-4 h-100"><h3 class="h6 fw-bold">Payment monitoring</h3><p class="small text-secondary mb-0">Applicants can review recorded payment history. Receipts are available for transactions marked as paid.</p></article></div>
            <div class="col-md-6"><article class="surface p-4 h-100"><h3 class="h6 fw-bold">Important reminders</h3><p class="small text-secondary mb-0">Rates and lease terms shown are system records, not a quotation or a complete statement of municipal policy. Confirm details with the Market Office.</p></article></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="how-to-apply" class="section-pad section-soft">
    <div class="container">
      <div class="text-center mb-4"><span class="text-success fw-semibold">APPLICATION PROCESS</span>
        <h2 class="fw-bold mt-2">How to apply for a stall</h2>
      </div>
      <div class="row g-3">
        @foreach([['01','Create an applicant account','Register with your personal details. The current registration form requires applicants to be at least 18 years old.'],['02','Log in to your applicant dashboard','Sign in with your username or email address and password.'],['03','Browse market stalls','Review building records, stall classifications, availability, and recorded rental rates.'],['04','Select a preferred available stall','Choose a stall that is currently marked Available. Unavailable stalls cannot accept applications.'],['05','Complete the application form','Enter your business purpose and attach an optional PDF, JPG, or PNG supporting document.'],['06','Submit your application','The system records the request and shows it in your application list.'],['07','Wait for administrator review','Market staff review the application and record a decision.'],['08','Monitor your application status','Check the applicant dashboard and application page for status updates and notifications.'],['09','Follow lease processing instructions','If approved, staff can generate a lease. Follow the Market Office instructions for any additional processing.']] as [$number,$title,$text])
        <div class="col-md-6 col-lg-4">
          <div class="surface p-4 h-100"><span class="step-number">{{ $number }}</span>
            <h5 class="fw-bold mt-2">{{ $title }}</h5>
            <p class="text-secondary small mb-0">{{ $text }}</p>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <section id="faqs" class="section-pad bg-white">
    <div class="container">
      <div class="text-center mb-4"><span class="text-success fw-semibold">HELP AND ANSWERS</span><h2 class="fw-bold mt-2">Frequently asked questions</h2></div>
      <div class="accordion faq-accordion mx-auto" id="market-faqs" style="max-width:900px">
        @foreach([
          ['How do I register an account?','Select Register to open the applicant registration page and submit the requested information. Applicants must be at least 18 years old.'],
          ['How do I apply for a market stall?','Create an account, sign in, browse currently available stalls, choose one, enter your business purpose, and submit the application. An optional PDF, JPG, or PNG supporting document may be attached.'],
          ['How can I check stall availability?','Availability is shown in the Market Stalls section and in the applicant stall browser. Stalls that are inactive, need verification, have no remaining capacity, or are reserved by open applications are not offered for application.'],
          ['How can I check rental rates?','Open Market Stalls or Rental Information. Rates shown are the values currently recorded for each active stall; confirm them with the Market Office before proceeding.'],
          ['How do I know if my application is approved?','Application decisions are shown in your applicant dashboard and application list. The system also provides account notifications.'],
          ['Where can I track my application?','Sign in and open your applicant dashboard or My Applications to review application status and recorded remarks.'],
          ['How can I view my lease information?','After an application is approved and a lease is generated, sign in and open My Leases & Payments to view or download your contract.'],
          ['How can I check my payment history?','Open My Leases & Payments in your applicant account. Receipts are available for payments marked as paid.'],
          ['Who should I contact if I encounter a problem?','Use the Market Office contact details on this page if configured. You may also submit an inquiry; it is saved for administrator review and is not emailed automatically.'],
        ] as $index => [$question,$answer])
        <div class="accordion-item">
          <h3 class="accordion-header" id="faq-heading-{{ $index }}">
            <button class="accordion-button {{ $index ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq-answer-{{ $index }}" aria-expanded="{{ $index ? 'false' : 'true' }}" aria-controls="faq-answer-{{ $index }}">{{ $question }}</button>
          </h3>
          <div id="faq-answer-{{ $index }}" class="accordion-collapse collapse {{ $index ? '' : 'show' }}" aria-labelledby="faq-heading-{{ $index }}" data-bs-parent="#market-faqs">
            <div class="accordion-body text-secondary">{{ $answer }}</div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <section id="contact" class="section-pad section-soft">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-5">
          <span class="text-success fw-semibold">GET IN TOUCH</span>
          <h2 class="fw-bold mt-2">Contact the Market Office</h2>
          <p class="text-secondary">For questions about stall records or applications, contact the municipal market office using the verified details below.</p>
          <div class="surface p-4">
            <h3 class="h5 fw-bold">{{ $contactSettings->office_name ?? 'Market Office' }}</h3>
            <dl class="mb-0">
              <dt class="mt-3">Official contact number</dt>
              <dd class="contact-detail mb-0">@if($contactSettings?->phone)<a href="tel:{{ $contactSettings->phone }}">{{ $contactSettings->phone }}</a>@else<span class="text-secondary">Not provided. An administrator can update this information.</span>@endif</dd>
              <dt class="mt-3">Official email address</dt>
              <dd class="contact-detail mb-0">@if($contactSettings?->email)<a href="mailto:{{ $contactSettings->email }}">{{ $contactSettings->email }}</a>@else<span class="text-secondary">Not provided. An administrator can update this information.</span>@endif</dd>
              <dt class="mt-3">Office address</dt>
              <dd class="contact-detail mb-0">{{ $contactSettings?->address ?: 'Not provided. An administrator can update this information.' }}</dd>
              <dt class="mt-3">Office operating hours</dt>
              <dd class="contact-detail mb-0">{{ $contactSettings?->hours ?: 'Not provided. An administrator can update this information.' }}</dd>
            </dl>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="surface p-4 p-md-5">
            <h3 class="h4 fw-bold">Send an inquiry</h3>
            <p class="small text-secondary">Your message will be recorded for administrator review. This form does not send email notifications.</p>
            @include('partials.alerts')
            <form method="POST" action="{{ route('contact.submit') }}">
              @csrf
              <div class="contact-trap" aria-hidden="true"><label for="contact-website">Leave this field empty</label><input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
              <div class="mb-3"><label class="form-label" for="contact-name">Full name</label><input id="contact-name" name="full_name" class="form-control" value="{{ old('full_name') }}" maxlength="120" autocomplete="name" required></div>
              <div class="mb-3"><label class="form-label" for="contact-email">Email address</label><input id="contact-email" name="email" type="email" class="form-control" value="{{ old('email') }}" maxlength="255" autocomplete="email" required></div>
              <div class="mb-3"><label class="form-label" for="contact-subject">Subject</label><input id="contact-subject" name="subject" class="form-control" value="{{ old('subject') }}" maxlength="150" required></div>
              <div class="mb-3"><label class="form-label" for="contact-message">Message</label><textarea id="contact-message" name="message" rows="5" class="form-control" maxlength="5000" required>{{ old('message') }}</textarea></div>
              <button type="submit" class="btn btn-success">Submit inquiry</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="site-footer py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-2"><img class="brand-logo" src="{{ asset('image/logocamal.jpg') }}" alt="Bayan ng Camalaniugan seal"><strong class="footer-title">Camalaniugan Public Market</strong></div>
          <p class="small mt-3 mb-0">Municipality of Camalaniugan<br>Public Market Stall &amp; Rental Management</p>
        </div>
        <div class="col-6 col-lg-3"><h2 class="h6 text-white fw-bold">Quick links</h2><ul class="list-unstyled small d-grid gap-2"><li><a href="#home">Home</a></li><li><a href="#about">About</a></li><li><a href="#features">Features</a></li><li><a href="#buildings">Market Stalls</a></li><li><a href="#rental-information">Rental Information</a></li><li><a href="#how-to-apply">How to Apply</a></li><li><a href="#faqs">FAQs</a></li><li><a href="#contact">Contact</a></li></ul></div>
        <div class="col-6 col-lg-3"><h2 class="h6 text-white fw-bold">Account access</h2><ul class="list-unstyled small d-grid gap-2"><li><a href="{{ route('login') }}" aria-label="Applicant Login">Login</a></li><li><a href="{{ route('admin.login') }}" aria-label="Admin Login">Login</a></li>@guest<li><a href="{{ route('register.form') }}">Register</a></li>@endguest</ul></div>
        <div class="col-lg-2"><h2 class="h6 text-white fw-bold">Market Office</h2><p class="small mb-1">{{ $contactSettings?->phone ?: 'Contact number not provided' }}</p><p class="small mb-0">{{ $contactSettings?->email ?: 'Email not provided' }}</p></div>
      </div>
      <hr class="border-light opacity-25 my-4">
      <p class="small text-center mb-0">© {{ now()->year }} Municipality of Camalaniugan · Public Market Management System</p>
    </div>
  </footer>

  <div class="modal fade" id="stallModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header">
          <div><span class="text-success small fw-semibold">STALL DETAILS</span>
            <h5 class="modal-title fw-bold" id="modal-number"></h5>
          </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <dl class="row mb-0">
            <dt class="col-5">Building</dt>
            <dd class="col-7" id="modal-building"></dd>
            <dt class="col-5">Stall type</dt>
            <dd class="col-7" id="modal-type"></dd>
            <dt class="col-5">Location</dt>
            <dd class="col-7" id="modal-location"></dd>
            <dt class="col-5">Rental rate</dt>
            <dd class="col-7" id="modal-rate"></dd>
            <dt class="col-5">Availability</dt>
            <dd class="col-7" id="modal-status"></dd>
            <dt class="col-5">Remaining application spaces</dt>
            <dd class="col-7" id="modal-capacity"></dd>
          </dl>
        </div>
        <div class="modal-footer"><a href="{{ route('login') }}" id="modal-apply" class="btn btn-success">Apply Now</a><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button></div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script>
    const publicNav = document.getElementById('public-nav');
    publicNav.querySelectorAll('a[href^="#"]').forEach(link => {
      link.addEventListener('click', () => {
        if (window.bootstrap && publicNav.classList.contains('show')) {
          window.bootstrap.Collapse.getOrCreateInstance(publicNav).hide();
        }
      });
    });

    const sectionLinks = [...publicNav.querySelectorAll('.nav-link[href^="#"]')];
    const observedSections = sectionLinks
      .map(link => document.querySelector(link.getAttribute('href')))
      .filter(Boolean);
    if ('IntersectionObserver' in window) {
      const sectionObserver = new IntersectionObserver(entries => {
        const active = entries.filter(entry => entry.isIntersecting)
          .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
        if (!active) return;
        sectionLinks.forEach(link => {
          const isActive = link.getAttribute('href') === '#' + active.target.id;
          link.classList.toggle('active', isActive);
          if (isActive) link.setAttribute('aria-current', 'location');
          else link.removeAttribute('aria-current');
        });
      }, { rootMargin: '-20% 0px -65% 0px', threshold: [0, .25, .5] });
      observedSections.forEach(section => sectionObserver.observe(section));
    }

    const stallTiles = [...document.querySelectorAll('.stall-tile')];
    document.getElementById('building-filter')?.addEventListener('change', event => {
      window.location.href = '{{ route('landing') }}?building=' + encodeURIComponent(event.target.value) + '#buildings';
    });
    const filterStalls = () => {
      const availability = document.getElementById('availability-filter').value;
      const category = document.getElementById('category-filter').value;
      let visible = 0;
      stallTiles.forEach(tile => {
        const matches = (!availability || tile.dataset.status === availability)
          && (!category || tile.dataset.category === category);
        tile.classList.toggle('d-none', !matches);
        if (matches) visible++;
      });
      const emptyState = document.getElementById('stall-filter-empty');
      if (emptyState) emptyState.hidden = visible > 0;
    };
    document.getElementById('availability-filter')?.addEventListener('change', filterStalls);
    document.getElementById('category-filter')?.addEventListener('change', filterStalls);

    document.getElementById('stallModal').addEventListener('show.bs.modal', function(event) {
      const b = event.relatedTarget;
      ['number', 'building', 'type', 'location', 'rate', 'capacity'].forEach(k => document.getElementById('modal-' + k).textContent = b.dataset[k] || '—');
      document.getElementById('modal-status').textContent = b.dataset.statusLabel || '—';
      const applyButton = document.getElementById('modal-apply');
      applyButton.href = b.dataset.applyUrl || '#';
      applyButton.classList.toggle('d-none', b.dataset.apply !== 'yes');
    });
  </script>
</body>

</html>