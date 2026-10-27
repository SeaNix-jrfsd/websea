@extends('layouts.app')
@section('title', 'Create account · WEBSEA')
@push('head')
<style>
.field{display:block;width:100%;font:inherit;font-size:16px;padding:12px 14px;border:1px solid var(--mist);border-radius:12px;background:#fff;margin:6px 0 14px}
.err{color:#B91C1C;font-size:13px;margin:-8px 0 12px}
.alt-link{margin-top:18px;font-size:14px;color:var(--mute)}
.alt-link a{color:var(--blue)}
</style>
@endpush
@section('content')
<h1 class="page">Create your account</h1>
<p class="sub">Just an email and a password. At least 8 characters.</p>

<form method="POST" action="{{ route('register.submit') }}">
  @csrf
  <label class="sub" for="email">Email</label>
  <input class="field" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autocapitalize="none" required>
  @error('email')<p class="err">{{ $message }}</p>@enderror

  <label class="sub" for="password">Password</label>
  <input class="field" id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
  @error('password')<p class="err">{{ $message }}</p>@enderror

  <button class="btn" type="submit">Create account</button>
</form>

<p class="alt-link">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
