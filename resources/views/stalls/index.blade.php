@extends('layouts.app')
@section('title','Stall Management')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
  <form class="d-flex gap-2"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Stall number"><select name="building_id" class="form-select"><option value="">All buildings</option>@foreach($buildings as $building)<option value="{{ $building->id }}" @selected(request('building_id')==$building->id)>{{ $building->code }}</option>@endforeach</select><button class="btn btn-outline-secondary">Filter</button></form>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('stalls.import') }}" class="btn btn-outline-primary"><i class="bi bi-upload me-1"></i>Import Stalls</a>
    <a href="{{ route('stalls.create') }}" class="btn btn-primary">+ Add Stall</a>
  </div>
</div>
@if($stalls->total() === 0)
<div class="alert alert-info d-flex align-items-center gap-3"><i class="bi bi-grid-3x3-gap fs-4"></i><div><strong>No market stalls have been registered yet.</strong><div class="small">Add stalls only after confirming their details from municipal records.</div></div></div>
@endif
<div class="card shadow-sm"><div class="table-responsive"><table id="occupants" class="table mb-0 align-middle">
<thead><tr><th>Stall</th><th>Building</th><th>Occupant</th><th>Rate</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($stalls as $s)
<tr><td class="fw-semibold">{{ $s->stall_number }} @if($s->shared_group)<span class="badge text-bg-info">{{ $s->shared_group }}</span>@endif</td><td>{{ $s->building?->code }} · {{ $s->location }}</td><td>{{ $s->occupant_name ?? '—' }}</td>
<td>₱{{ number_format((float)($s->rental_rate ?? $s->monthly_rate),2) }}/{{ $s->payment_frequency==='daily'?'day':'month' }}</td>
@php $availability = $s->availabilityStatus(); @endphp
<td><span class="badge bg-{{ $availability==='available'?'success':($availability==='pending'?'warning':($availability==='occupied'?'danger':'secondary')) }}">{{ ['available'=>'Available','pending'=>'Pending application','occupied'=>'Occupied','inactive'=>'Inactive','verification'=>'Verify record'][$availability] }}</span>
@if($s->source_notes)<div class="small text-muted">{{ $s->source_notes }}</div>@endif</td>
<td class="text-end text-nowrap"><a href="{{ route('stalls.edit',$s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form method="POST" action="{{ route('stalls.destroy',$s) }}" class="d-inline" data-swal-confirm="Delete this stall?" data-swal-text="Delete this stall only if it has no history. This action cannot be undone." data-swal-confirm-button="Delete stall">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty <tr><td colspan="6" class="text-center text-muted">No stalls match this filter.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $stalls->links('pagination::bootstrap-5') }}</div>
@endsection
