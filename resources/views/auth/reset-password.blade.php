@extends('layouts.guest')

@section('title', __('cms.auth.reset_password_title'))
@section('auth_heading', __('cms.auth.reset_password_title'))
@section('auth_subheading', __('cms.fields.new_password'))

@section('content')
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">{{ __('cms.fields.email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">{{ __('cms.fields.new_password') }}</label>
        <input id="password" type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-4">
        <label for="password_confirmation" class="form-label small fw-semibold">{{ __('cms.fields.password_confirmation') }}</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">{{ __('cms.auth.reset_password_title') }}</button>
</form>
@endsection
