@extends('layouts.guest')

@section('title', __('cms.auth.two_factor_title'))
@section('auth_heading', __('cms.auth.two_factor_title'))
@section('auth_subheading', __('cms.auth.two_factor_subtitle'))

@section('content')
<form method="POST" action="{{ route('two-factor.verify') }}">
    @csrf
    <div class="mb-4">
        <label for="code" class="form-label small fw-semibold">{{ __('cms.auth.two_factor_code') }}</label>
        <input id="code" type="text" name="code" class="form-control form-control-lg text-center fw-bold" placeholder="123456" required autofocus autocomplete="one-time-code">
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">{{ __('cms.auth.verify_code') }}</button>
</form>
<form method="POST" action="{{ route('logout') }}" class="text-center">
    @csrf
    <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-none">{{ __('cms.nav.logout') }}</button>
</form>
@endsection
