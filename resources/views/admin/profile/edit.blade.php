@extends('layouts.admin')

@section('title', __('cms.nav.profile'))
@section('page_title', __('cms.nav.profile'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.profile') }}</span> @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header"><h2 class="card-title">{{ __('cms.nav.profile') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf @method('PUT')
                    <x-ui.form-field :label="__('cms.fields.name_en')" required>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </x-ui.form-field>
                    <div class="row g-3">
                        <div class="col-md-6"><x-ui.form-field :label="__('cms.fields.job_title_en')"><input type="text" name="job_title_en" value="{{ old('job_title_en', $user->job_title_en) }}" class="form-control"></x-ui.form-field></div>
                        <div class="col-md-6"><x-ui.form-field :label="__('cms.fields.job_title_ar')"><input type="text" name="job_title_ar" value="{{ old('job_title_ar', $user->job_title_ar) }}" class="form-control" dir="rtl"></x-ui.form-field></div>
                        <div class="col-md-4"><x-ui.form-field :label="__('cms.fields.phone')"><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></x-ui.form-field></div>
                        <div class="col-md-4"><x-ui.form-field :label="__('cms.fields.locale')"><select name="locale" class="form-select"><option value="en" @selected($user->locale === 'en')>{{ __('cms.ui.english') }}</option><option value="ar" @selected($user->locale === 'ar')>{{ __('cms.ui.arabic') }}</option></select></x-ui.form-field></div>
                        <div class="col-md-4"><x-ui.form-field :label="__('cms.fields.theme')"><select name="theme" class="form-select"><option value="light" @selected($user->theme === 'light')>Light</option><option value="dark" @selected($user->theme === 'dark')>Dark</option></select></x-ui.form-field></div>
                    </div>
                    <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('cms.fields.password') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.password') }}">
                    @csrf @method('PUT')
                    <x-ui.form-field :label="__('cms.fields.current_password')" required><input type="password" name="current_password" class="form-control" required></x-ui.form-field>
                    <x-ui.form-field :label="__('cms.fields.new_password')" required><input type="password" name="password" class="form-control" required></x-ui.form-field>
                    <x-ui.form-field :label="__('cms.fields.password_confirmation')" required><input type="password" name="password_confirmation" class="form-control" required></x-ui.form-field>
                    <x-ui.button type="submit" variant="secondary">{{ __('cms.actions.update') }}</x-ui.button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <h2 class="card-title">{{ __('cms.auth.two_factor_title') }}</h2>
                <x-ui.status-badge :status="$user->hasTwoFactorEnabled() ? 'active' : 'draft'" :label="$user->hasTwoFactorEnabled() ? __('cms.status.enabled') : __('cms.status.disabled')" />
            </div>
            <div class="card-body">
                @if(session('recovery_codes'))
                    <div class="alert alert-warning small">
                        <strong>{{ __('cms.ui.recovery_codes_notice') }}</strong>
                        <div class="mt-2 font-monospace d-flex flex-wrap gap-1">
                            @foreach(session('recovery_codes') as $rc)
                                <span class="msa-faculty-chip">{{ $rc }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($user->hasTwoFactorEnabled())
                    <p class="small text-muted">{{ __('cms.ui.two_factor_active') }}</p>
                    <form method="POST" action="{{ route('admin.profile.2fa.disable') }}">
                        @csrf @method('DELETE')
                        <x-ui.form-field :label="__('cms.fields.current_password')" required>
                            <input type="password" name="current_password" class="form-control form-control-sm" required>
                        </x-ui.form-field>
                        <x-ui.button type="submit" variant="danger" size="sm">{{ __('cms.actions.deactivate') }}</x-ui.button>
                    </form>
                @elseif($pendingSecret)
                    <p class="small">{{ __('cms.ui.two_factor_setup_hint') }}</p>
                    <div class="p-3 rounded bg-body-tertiary border font-monospace small mb-3">
                        <div><strong>Key:</strong> {{ $pendingSecret }}</div>
                        <div class="text-truncate mt-1"><strong>URI:</strong> {{ $provisioningUri }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.profile.2fa.confirm') }}" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="code" class="form-control form-control-sm" placeholder="123456" maxlength="6" required>
                        <x-ui.button type="submit" variant="primary" size="sm">{{ __('cms.actions.activate') }}</x-ui.button>
                    </form>
                @else
                    <p class="small text-muted">{{ __('cms.ui.two_factor_inactive') }}</p>
                    <form method="POST" action="{{ route('admin.profile.2fa.initiate') }}">
                        @csrf
                        <x-ui.button type="submit" variant="gold" size="sm">{{ __('cms.actions.activate') }}</x-ui.button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('cms.ui.faculty_assignments') }}</h2></div>
            <div class="card-body">
                @if($user->globalRoles->isNotEmpty())
                    <div class="mb-3">
                        <div class="small text-muted mb-1">{{ __('cms.ui.global_roles') }}</div>
                        @foreach($user->globalRoles as $role)
                            <span class="msa-faculty-chip me-1">{{ $role->translated('display_name') }}</span>
                        @endforeach
                    </div>
                @endif
                @if($user->facultyAssignments->isNotEmpty())
                    <div class="list-group list-group-flush">
                        @foreach($user->facultyAssignments as $assignment)
                            <div class="list-group-item px-0 d-flex justify-content-between small bg-transparent">
                                <span>{{ $assignment->faculty?->translated('name') }}</span>
                                <span class="msa-faculty-chip">{{ $assignment->role?->translated('display_name') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
