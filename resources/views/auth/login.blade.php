@extends('auth.layout')
@section('title', 'Sign in')
@section('form')
<small class="eyebrow">SECURE PLATFORM ACCESS</small>
<h1>Welcome to AniDirect</h1>
<p class="muted">Sign in to your portal to continue.</p>
@if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login.post') }}">@csrf
  <label>Institutional Email / CDA Username<input type="text" name="email" value="{{ old('email') }}" placeholder="name@organization.gov.ph" autocomplete="username" required></label>
  <label>Password<input type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required></label>
  <button class="btn primary block">Sign in to your portal <span>→</span></button>
</form>
<p class="center small"><a class="link" href="#" onclick="alert('Please contact your portal administrator to reset your password.');return false">Forgot Password?</a><span class="muted"> · </span><a class="link" href="{{ route('register') }}">Create an account</a></p>
<div class="auth-footnote">Authorized cooperative, institutional buyer and MAO accounts only. Your portal is assigned automatically from your account role.</div>
@endsection
