@extends('layouts.guest')

@section('title', __('cms.auth.login_title'))
@section('auth_heading', __('cms.auth.login_title'))
@section('auth_subheading', __('cms.auth.login_subtitle'))

@section('content')
<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">{{ __('cms.fields.email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="email">
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="password" class="form-label small fw-semibold mb-0">{{ __('cms.fields.password') }}</label>
            <a href="{{ route('password.request') }}" class="small text-decoration-none">{{ __('cms.auth.forgot_password') }}</a>
        </div>
        <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
    </div>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
        <label class="form-check-label small" for="remember">{{ __('cms.auth.remember_me') }}</label>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
        <i class="fa-solid fa-right-to-bracket me-2"></i>{{ __('cms.auth.sign_in') }}
    </button>

    @if(app()->environment('local'))
        <div class="mt-4 p-3 rounded bg-body-tertiary border small">
            <div class="fw-semibold mb-1"><i class="fa-solid fa-flask me-1 text-warning"></i>Local Demo Accounts</div>
            <div class="text-muted">
                Super Admin: <code>superadmin@msa.edu.eg</code> / <code>Password@123</code><br>
                Faculty Admin (CS): <code>cs.admin@msa.edu.eg</code> / <code>Password@123</code><br>
                Multi-Faculty Editor: <code>editor@msa.edu.eg</code> / <code>Password@123</code>
            </div>
        </div>
    @endif
</form>
@endsection
