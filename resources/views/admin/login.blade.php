@extends('layouts.app')
@section('title', 'Admin · WEBSEA')
@push('head')
<style>
.field{display:block;width:100%;font:inherit;font-size:16px;padding:12px 14px;border:1px solid var(--mist);border-radius:12px;background:#fff;margin:6px 0 14px}
.err{color:#B91C1C;font-size:13px;margin:-6px 0 12px}
</style>
@endpush
@section('content')
<h1 class="page">Admin</h1>
<form method="POST" action="{{ route('admin.login.submit') }}">
  @csrf
  <label for="password" class="sub">Password</label>
  <input class="field" id="password" name="password" type="password" autocomplete="current-password" required>
  @error('password')<p class="err">{{ $message }}</p>@enderror
  <button class="btn" type="submit">Sign in</button>
</form>
@endsection
