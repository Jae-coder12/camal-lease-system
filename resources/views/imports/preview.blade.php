@extends('layouts.app')
@section('title', 'Preview ' . $label . ' Import')
@section('content')
@php($routePrefix = $type)
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
  <p class="mb-0 text-secondary">Review every row before confirming. No records have been changed yet.</p>
  <a class="btn btn-outline-secondary btn-sm" href="{{ route($routePrefix . '.import') }}">Upload another file</a>
</div>
@if(!empty($staleConflict))
  <div class="alert alert-warning">Records changed after the preview. No rows were imported. Review the updated errors and upload a corrected file.</div>
@endif
<div class="row g-3 mb-3">
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">File</div><strong class="text-break">{{ $filename }}</strong></div></div></div>
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Data rows</div><strong>{{ number_format($totalRows) }}</strong></div></div></div>
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Valid rows</div><strong class="text-success">{{ number_format($validRows) }}</strong></div></div></div>
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Rows with errors</div><strong class="{{ $invalidRows ? 'text-danger' : 'text-success' }}">{{ number_format($invalidRows) }}</strong></div></div></div>
</div>
@if($blankRows > 0)
  <p class="small text-muted">{{ number_format($blankRows) }} completely blank row(s) were ignored.</p>
@endif
@if($invalidRows > 0)
  <div class="alert alert-danger d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div><strong>Import blocked.</strong> Fix the errors and upload the corrected file. No records will be partially imported.</div>
    <a class="btn btn-sm btn-outline-danger" href="{{ $errorReportRoute }}"><i class="bi bi-download me-1"></i>Download error report</a>
  </div>
@else
  <div class="alert alert-success">All {{ number_format($totalRows) }} data rows passed validation and can be imported together.</div>
@endif
<div class="card shadow-sm">
  <div class="card-header bg-white d-flex justify-content-between align-items-center gap-2">
    <strong>Data preview</strong>
    @if($totalRows > count($previewRows))<span class="small text-muted">Showing first {{ count($previewRows) }} of {{ number_format($totalRows) }} rows</span>@endif
  </div>
  <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
      <thead><tr><th>Row</th>@foreach($headings as $heading)<th>{{ str($heading)->replace('_', ' ')->title() }}</th>@endforeach<th>Validation</th></tr></thead>
      <tbody>
      @foreach($previewRows as $row)
        <tr class="{{ $row['errors'] ? 'table-danger' : '' }}">
          <td>{{ $row['row_number'] }}</td>
          @foreach($headings as $heading)<td class="text-break">{{ is_scalar($row['values'][$heading] ?? null) ? ($row['values'][$heading] ?? '—') : '—' }}</td>@endforeach
          <td class="small">
            @forelse($row['errors'] as $field => $messages)
              <div><strong>{{ str($field)->replace('_', ' ')->title() }}:</strong> {{ implode(' ', $messages) }}</div>
            @empty<span class="text-success">Valid</span>@endforelse
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>
<div class="d-flex flex-wrap gap-2 mt-3">
  @if($invalidRows === 0)
    <form method="POST" action="{{ route($routePrefix . '.import.commit') }}"
      data-swal-confirm="Import these {{ $label }}?"
      data-swal-text="This will add {{ $totalRows }} new records. Existing records will not be overwritten."
      data-swal-confirm-button="Confirm import"
      data-swal-danger="false">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <button class="btn btn-success" type="submit"><i class="bi bi-cloud-arrow-up me-1"></i>Confirm and import {{ $label }}</button>
    </form>
  @endif
  <a class="btn btn-outline-secondary" href="{{ route($routePrefix . '.import') }}">Cancel import</a>
</div>
@endsection
