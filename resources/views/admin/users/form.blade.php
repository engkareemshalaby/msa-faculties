@extends('layouts.admin')

@section('title', $user->exists ? __('cms.actions.edit').' '.$user->name : __('cms.actions.create').' '.__('cms.nav.users'))
@section('page_title', $user->exists ? $user->name : __('cms.actions.create').' '.__('cms.nav.users'))
@section('breadcrumbs') / <a href="{{ route('admin.users.index') }}">{{ __('cms.nav.users') }}</a> / {{ $user->exists ? __('cms.actions.edit') : __('cms.actions.create') }} @endsection

@section('content')
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf
    @if($user->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.name_en') }} *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.email') }} *</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.password') }} {{ $user->exists ? '(leave blank to keep)' : '*' }}</label>
                            <input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }}>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.password_confirmation') }}</label>
                            <input type="password" name="password_confirmation" class="form-control" {{ $user->exists ? '' : 'required' }}>
                        </div>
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
                                <option value="en" @selected(old('locale', $user->locale) === 'en')>English</option>
                                <option value="ar" @selected(old('locale', $user->locale) === 'ar')>العربية</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="u_active" @checked(old('is_active', $user->is_active))>
                                <label class="form-check-label small fw-semibold" for="u_active">{{ __('cms.status.active') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @if($globalRoles->isNotEmpty())
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Global Roles (Super Admin Only)</h3></div>
                <div class="card-body">
                    @php($selectedGlobal = old('global_roles', $user->exists ? $user->globalRoles->pluck('id')->all() : []))
                    @foreach($globalRoles as $role)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="global_roles[]" value="{{ $role->id }}" id="gr_{{ $role->id }}" @checked(in_array($role->id, $selectedGlobal))>
                            <label class="form-check-label small fw-semibold" for="gr_{{ $role->id }}">{{ $role->translated('display_name') }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-header"><h3 class="card-title">Multi-Faculty Role Assignments</h3></div>
                <div class="card-body">
                    @php($assignments = $user->exists ? $user->facultyAssignments->pluck('role_id', 'faculty_id')->all() : [])
                    @foreach($faculties as $faculty)
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">{{ $faculty->translated('name') }} ({{ $faculty->code }})</label>
                            <select name="faculty_roles[{{ $faculty->id }}]" class="form-select form-select-sm">
                                <option value="">— No access —</option>
                                @foreach($facultyRoles as $role)
                                    <option value="{{ $role->id }}" @selected((int) old('faculty_roles.'.$faculty->id, $assignments[$faculty->id] ?? 0) === $role->id)>
                                        {{ $role->translated('display_name') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ __('cms.actions.save') }}</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">{{ __('cms.actions.cancel') }}</a>
    </div>
</form>
@endsection
