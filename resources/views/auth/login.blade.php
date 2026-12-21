@extends('layouts.guest')

@section('title', __('cms.auth.login_title'))
@section('auth_heading', __('cms.auth.login_title'))
@section('auth_subheading', __('cms.auth.login_subtitle'))

@section('content')
<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <x-ui.form-field :label="__('cms.fields.email')" for="email" required>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="email">
    </x-ui.form-field>

    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="password" class="form-label mb-0">{{ __('cms.fields.password') }} <span class="text-danger">*</span></label>
            <a href="{{ route('password.request') }}" class="small">{{ __('cms.auth.forgot_password') }}</a>
        </div>
        <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
    </div>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
        <label class="form-check-label small" for="remember">{{ __('cms.auth.remember_me') }}</label>
    </div>

    <x-ui.button type="submit" variant="primary" class="w-100 py-2">
        {{ __('cms.auth.sign_in') }}
    </x-ui.button>

    @if(app()->environment('local'))
        <div class="mt-4 p-3 rounded border bg-body-tertiary small">
            <div class="fw-semibold mb-2">{{ __('cms.ui.local_demo_accounts') }}</div>
            <div class="text-muted d-flex flex-column gap-1" style="font-size:0.78rem;">
                <div>Super Admin: <code>superadmin@msa.edu.eg</code> / <code>Password@123</code></div>
                <div>Faculty Admin: <code>cs.admin@msa.edu.eg</code> / <code>Password@123</code></div>
                <div>Editor: <code>editor@msa.edu.eg</code> / <code>Password@123</code></div>
            </div>
        </div>
    @endif
</form>
@endsection
