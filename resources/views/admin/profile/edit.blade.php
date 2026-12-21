@extends('layouts.admin')

@section('title', __('cms.nav.profile'))
@section('page_title', __('cms.nav.profile'))
@section('breadcrumbs') / {{ __('cms.nav.profile') }} @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header"><h3 class="card-title">{{ __('cms.nav.profile') }}</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.name_en') }}</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.job_title_en') }}</label>
                            <input type="text" name="job_title_en" value="{{ old('job_title_en', $user->job_title_en) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.job_title_ar') }}</label>
                            <input type="text" name="job_title_ar" value="{{ old('job_title_ar', $user->job_title_ar) }}" class="form-control" dir="rtl">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.phone') }}</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.locale') }}</label>
                            <select name="locale" class="form-select">
                                <option value="en" @selected($user->locale === 'en')>English</option>
                                <option value="ar" @selected($user->locale === 'ar')>العربية</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.theme') }}</label>
                            <select name="theme" class="form-select">
                                <option value="light" @selected($user->theme === 'light')>Light</option>
                                <option value="dark" @selected($user->theme === 'dark')>Dark</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('cms.actions.save') }}</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ __('cms.fields.password') }}</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.current_password') }}</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.new_password') }}</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.password_confirmation') }}</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-primary">{{ __('cms.actions.update') }}</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">{{ __('cms.auth.two_factor_title') }}</h3>
                <span class="badge {{ $user->hasTwoFactorEnabled() ? 'badge-status-published' : 'badge-status-draft' }}">
                    {{ $user->hasTwoFactorEnabled() ? __('cms.status.enabled') : __('cms.status.disabled') }}
                </span>
            </div>
            <div class="card-body">
                @if(session('recovery_codes'))
                    <div class="alert alert-warning small">
                        <strong>Save your recovery codes securely:</strong>
                        <div class="mt-2 font-monospace">
                            @foreach(session('recovery_codes') as $rc)
                                <span class="badge text-bg-dark me-1 mb-1">{{ $rc }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($user->hasTwoFactorEnabled())
                    <p class="small text-muted">Two-factor authentication is active on your account.</p>
                    <form method="POST" action="{{ route('admin.profile.2fa.disable') }}">
                        @csrf
                        @method('DELETE')
                        <div class="mb-2">
                            <label class="form-label small">{{ __('cms.fields.current_password') }}</label>
                            <input type="password" name="current_password" class="form-control form-control-sm" required>
                        </div>
                        <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('cms.actions.deactivate') }}</button>
                    </form>
                @elseif($pendingSecret)
                    <p class="small">Add this secret key to Google Authenticator / Microsoft Authenticator / Authy, then confirm with a 6-digit code:</p>
                    <div class="p-3 rounded bg-body-tertiary border font-monospace small mb-3">
                        <div><strong>Secret:</strong> {{ $pendingSecret }}</div>
                        <div class="text-truncate mt-1"><strong>URI:</strong> {{ $provisioningUri }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.profile.2fa.confirm') }}" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="code" class="form-control form-control-sm" placeholder="6-digit code" maxlength="6" required>
                        <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.activate') }}</button>
                    </form>
                @else
                    <p class="small text-muted">Protect your administration account with TOTP two-factor authentication.</p>
                    <form method="POST" action="{{ route('admin.profile.2fa.initiate') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-gold">{{ __('cms.actions.activate') }} 2FA</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Assigned Roles & Faculties</h3></div>
            <div class="card-body">
                @if($user->globalRoles->isNotEmpty())
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Global Roles</div>
                        @foreach($user->globalRoles as $role)
                            <span class="badge bg-primary me-1">{{ $role->translated('display_name') }}</span>
                        @endforeach
                    </div>
                @endif
                @if($user->facultyAssignments->isNotEmpty())
                    <div class="small text-muted mb-1">Faculty Assignments</div>
                    <ul class="list-group list-group-flush">
                        @foreach($user->facultyAssignments as $assignment)
                            <li class="list-group-item px-0 d-flex justify-content-between small">
                                <span>{{ $assignment->faculty?->translated('name') }}</span>
                                <span class="badge text-bg-light border">{{ $assignment->role?->translated('display_name') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
