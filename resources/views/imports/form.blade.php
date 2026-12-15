@extends('layouts.app')
@section('title', 'Import ' . \Illuminate\Support\Str::title($type))
@section('content')
@php($routePrefix = $type)
<div class="row justify-content-center">
  <div class="col-12 col-xxl-10">
    <div class="card shadow-sm">
      <div class="card-header bg-white fw-semibold">Import {{ \Illuminate\Support\Str::title($type) }}</div>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-lg-5">
            <h2 class="h6 fw-bold text-primary">1. Download a template</h2>
            <p class="small text-secondary">Use the supplied column headings. You can upload CSV, XLS, or XLSX files.</p>
            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-outline-primary btn-sm" href="{{ route($routePrefix . '.import.template', ['format' => 'xlsx']) }}"><i class="bi bi-file-earmark-excel me-1"></i>Excel template</a>
              <a class="btn btn-outline-secondary btn-sm" href="{{ route($routePrefix . '.import.template', ['format' => 'csv']) }}"><i class="bi bi-filetype-csv me-1"></i>CSV template</a>
            </div>
            <div class="mt-4">
              <h3 class="h6 fw-bold text-primary">Required columns</h3>
              <div class="d-flex flex-wrap gap-1">
                @foreach($headings as $heading)<span class="badge text-bg-light border">{{ $heading }}</span>@endforeach
              </div>
              <p class="form-text mt-2 mb-0">For Excel workbooks, the first worksheet is used. Building codes and stall numbers should be stored as text to preserve leading zeroes.</p>
              @if($type === 'buildings')
                <p class="small text-secondary mt-3 mb-0">Building codes must be unique, use letters, numbers, dashes, or underscores, and be no longer than 10 characters. Names are required. Leave <code>is_active</code> blank to default to active; accepted values include true/false, yes/no, and active/inactive.</p>
              @else
                <p class="small text-secondary mt-3 mb-0">Each <code>building_code</code> must match an existing building. Stall numbers are globally unique. Rates and size must be non-negative with up to 2 decimals; payment frequency is monthly or daily; shared capacity is 1–20; status is available or inactive. Stall type is free text (up to 80 characters).</p>
              @endif
            </div>
          </div>
          <div class="col-lg-7">
            <h2 class="h6 fw-bold text-primary">2. Upload and preview</h2>
            <div class="alert alert-info py-2 small">
              Imports are limited to 5 MB and 5,000 worksheet rows after the header. All non-blank rows must pass validation before anything is saved. Existing records are never overwritten.
              @if($type === 'stalls')
                <br>Stall imports do not assign owners or create leases.
              @endif
            </div>
            <form method="POST" action="{{ route($routePrefix . '.import.preview') }}" enctype="multipart/form-data">
              @csrf
              <label class="form-label" for="import-file">Import file</label>
              <input id="import-file" name="file" type="file" class="form-control" accept=".csv,.xls,.xlsx" required>
              <div class="form-text mb-3">Accepted formats: CSV, XLS, XLSX. Maximum file size: 5 MB.</div>
              <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Validate and preview</button>
                <a class="btn btn-outline-secondary" href="{{ route($routePrefix . '.index') }}">Cancel</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
