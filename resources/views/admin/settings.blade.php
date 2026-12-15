@extends('layouts.app')
@section('title','Administrator Settings')
@section('content')
<div class="row g-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3"><h2 class="h6 mb-0 fw-bold">Public market office contact details</h2></div>
      <div class="card-body p-4">
        <p class="text-secondary">Only enter details verified by the municipality. Blank fields are shown publicly as not provided.</p>
        <form method="POST" action="{{ route('admin.settings.contact.update') }}">
          @csrf @method('PUT')
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="office_name">Office name</label><input id="office_name" name="office_name" value="{{ old('office_name', $contactSettings->office_name ?? '') }}" class="form-control" maxlength="150" placeholder="Market Office"></div>
            <div class="col-md-6"><label class="form-label" for="phone">Official contact number</label><input id="phone" name="phone" value="{{ old('phone', $contactSettings->phone ?? '') }}" class="form-control" maxlength="40" autocomplete="tel"></div>
            <div class="col-md-6"><label class="form-label" for="contact_email">Official email address</label><input id="contact_email" name="email" type="email" value="{{ old('email', $contactSettings->email ?? '') }}" class="form-control" maxlength="255" autocomplete="email"></div>
            <div class="col-md-6"><label class="form-label" for="hours">Office operating hours</label><input id="hours" name="hours" value="{{ old('hours', $contactSettings->hours ?? '') }}" class="form-control" maxlength="150" placeholder="Enter verified office hours"></div>
            <div class="col-12"><label class="form-label" for="address">Office address</label><input id="address" name="address" value="{{ old('address', $contactSettings->address ?? '') }}" class="form-control" maxlength="255" autocomplete="street-address"></div>
          </div>
          <button type="submit" class="btn btn-success mt-3"><i class="bi bi-check2-circle me-1"></i>Save public contact details</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3"><h2 class="h6 mb-0 fw-bold">Contact inquiries</h2></div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Received</th><th>Name / email</th><th>Subject</th><th>Message</th></tr></thead>
          <tbody>
            @forelse($inquiries as $inquiry)
              <tr><td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($inquiry->created_at)->format('M d, Y · g:i A') }}</td><td>{{ $inquiry->full_name }}<br><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></td><td>{{ $inquiry->subject }}</td><td class="text-break" style="min-width:240px">{{ $inquiry->message }}</td></tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-4"><i class="bi bi-chat-square-text d-block fs-4 mb-2"></i>No contact inquiries have been received yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer small text-muted">Inquiries are stored for administrator review; they are not emailed automatically.</div>
    </div>
  </div>
  <div class="col-xl-8">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3"><h2 class="h6 mb-0 fw-bold">Account settings</h2></div>
      <div class="card-body p-4">
        <p class="text-secondary">Update the administrator account used to access the municipal market portal.</p>
        <form method="POST" action="{{ route('admin.settings.update') }}">
          @csrf @method('PUT')
          <div class="mb-3"><label class="form-label" for="name">Name</label><input id="name" name="name" value="{{ old('name',$user->name) }}" class="form-control" maxlength="150" required autocomplete="name"></div>
          <div class="mb-4"><label class="form-label" for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email',$user->email) }}" class="form-control" required autocomplete="email"></div>
          <hr>
          <h3 class="h6 fw-bold mt-4">Change password <span class="text-muted fw-normal">(optional)</span></h3>
          <p class="small text-secondary">Use at least 12 characters. Your current password is required to save a new one.</p>
          <div class="mb-3"><label class="form-label" for="current_password">Current password</label><input id="current_password" name="current_password" type="password" class="form-control" autocomplete="current-password"></div>
          <div class="row g-3 mb-4">
            <div class="col-md-6"><label class="form-label" for="password">New password</label><input id="password" name="password" type="password" class="form-control" autocomplete="new-password"></div>
            <div class="col-md-6"><label class="form-label" for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password"></div>
          </div>
          <button type="submit" class="btn btn-success"><i class="bi bi-check2-circle me-1"></i>Save account settings</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-3"><span class="app-user-avatar"><i class="bi bi-shield-lock"></i></span><div><h2 class="h6 fw-bold mb-1">Administrator access</h2><span class="badge text-bg-success">Protected account</span></div></div>
        <p class="small text-secondary mb-0">Administrative routes require an authenticated administrator account. Changes to this profile are recorded in the activity log.</p>
      </div>
    </div>
  </div>
</div>
@endsection
