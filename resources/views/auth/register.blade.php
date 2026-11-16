@extends('auth.layout')
@section('title', 'Create account')
@section('form')
<small class="eyebrow">NEW ACCOUNT REGISTRATION</small>
<h1>Create your account</h1>
<p class="muted">Register your organization to access AniDirect.</p>
@if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('register.post') }}">@csrf
  <label>Full Name<input name="name" value="{{ old('name') }}" placeholder="Your full name" autocomplete="name" required></label>
  <label>Organization / Agency<input name="organization" value="{{ old('organization') }}" placeholder="Organization name" required></label>
  <label>Official Email<input type="email" name="email" value="{{ old('email') }}" placeholder="name@organization.gov.ph" autocomplete="email" required></label>
  <div class="two">
    <label>Password<input type="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" required></label>
    <label>Confirm Password<input type="password" name="password_confirmation" placeholder="Repeat password" autocomplete="new-password" required></label>
  </div>
  <label>Account Type
    <select name="role" required>@foreach($roles as $k => $v)<option value="{{ $k }}" @selected(old('role') === $k)>{{ $v }}</option>@endforeach</select>
  </label>
  <button class="btn primary block">Create AniDirect account <span>→</span></button>
</form>
<p class="center small">Already registered? <a class="link" href="{{ route('login') }}">Sign in</a></p>
<div class="auth-footnote">Administrator accounts cannot be created here. They are issued by the system administrator.</div>
@endsection
