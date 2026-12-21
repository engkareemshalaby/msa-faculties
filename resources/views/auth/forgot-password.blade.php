@extends('layouts.guest')

@section('title', __('cms.auth.reset_password_title'))
@section('auth_heading', __('cms.auth.reset_password_title'))
@section('auth_subheading', __('cms.auth.send_reset_link'))

@section('content')
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">{{ __('cms.fields.email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">{{ __('cms.auth.send_reset_link') }}</button>
    <div class="text-center">
        <a href="{{ route('login') }}" class="small text-decoration-none">{{ __('cms.auth.back_to_login') }}</a>
    </div>
</form>
@endsection
