@extends('layouts.auth')
@section('title','Administrator Sign In')
@section('icon','bi-shield-lock')
@section('eyebrow','Authorized personnel')
@section('heading','Administrator sign in')
@section('description','Use your municipal administrator credentials to access market management tools.')
@section('form')
<form method="POST" action="{{ route('admin.login.submit') }}" novalidate>
  @csrf
  <div class="mb-3">
    <label class="form-label" for="login">Username or email</label>
    <div class="auth-input-icon"><input id="login" name="login" type="text" value="{{ old('login') }}" class="form-control" required autofocus autocomplete="username" placeholder="Administrator username or email"></div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="password">Password</label>
    <div class="auth-input-icon"><input id="password" type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="Enter your password"><button class="auth-password-toggle" type="button" data-password-toggle="password" aria-label="Show password"><i class="bi bi-eye"></i></button></div>
  </div>
  <div class="form-check mb-4"><input type="checkbox" name="remember" class="form-check-input" id="remember" value="1" @checked(old('remember'))><label for="remember" class="form-check-label small">Remember me</label></div>
  <button class="btn btn-success auth-primary w-100" type="submit">Sign in to Admin Portal</button>
</form>
@endsection
@section('links')
<div class="auth-links"><a href="{{ route('login') }}">Applicant sign in</a></div>
<a href="{{ route('landing') }}" class="auth-back-button" aria-label="Back to home"><i class="bi bi-arrow-left" aria-hidden="true"></i>Back to home</a>
@endsection
