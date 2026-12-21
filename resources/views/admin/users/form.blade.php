@extends('layouts.admin')

@section('title', $user->exists ? $user->name : __('cms.actions.create').' '.__('cms.nav.users'))
@section('page_title', $user->exists ? $user->name : __('cms.actions.create').' '.__('cms.nav.users'))
@section('breadcrumbs')
    <span>/</span> <a href="{{ route('admin.users.index') }}">{{ __('cms.nav.users') }}</a>
    <span>/</span> <span>{{ $user->exists ? __('cms.actions.edit') : __('cms.actions.create') }}</span>
@endsection

@section('content')
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf
    @if($user->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('cms.nav.users') }}</h2></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.name_en')" required>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.email')" required>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.password')" :required="!$user->exists" :help="$user->exists ? __('cms.ui.leave_blank_keep') : null">
                                <input type="password" name="password" class="form-control" @required(!$user->exists)>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.password_confirmation')" :required="!$user->exists">
                                <input type="password" name="password_confirmation" class="form-control" @required(!$user->exists)>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.job_title_en')">
                                <input type="text" name="job_title_en" value="{{ old('job_title_en', $user->job_title_en) }}" class="form-control">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.job_title_ar')">
                                <input type="text" name="job_title_ar" value="{{ old('job_title_ar', $user->job_title_ar) }}" class="form-control" dir="rtl">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-field :label="__('cms.fields.phone')" class="mb-0">
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-field :label="__('cms.fields.locale')" class="mb-0">
                                <select name="locale" class="form-select">
                                    <option value="en" @selected(old('locale', $user->locale) === 'en')>{{ __('cms.ui.english') }}</option>
                                    <option value="ar" @selected(old('locale', $user->locale) === 'ar')>{{ __('cms.ui.arabic') }}</option>
                                </select>
                            </x-ui.form-field>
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

        <div class="col-xl-5">
            @if($globalRoles->isNotEmpty())
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title">{{ __('cms.ui.global_roles') }}</h2></div>
                <div class="card-body">
                    @php($selectedGlobal = old('global_roles', $user->exists ? $user->globalRoles->pluck('id')->all() : []))
                    @foreach($globalRoles as $role)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="global_roles[]" value="{{ $role->id }}" id="gr_{{ $role->id }}" @checked(in_array($role->id, $selectedGlobal))>
                            <label class="form-check-label small fw-medium" for="gr_{{ $role->id }}">{{ $role->translated('display_name') }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('cms.ui.faculty_assignments') }}</h2></div>
                <div class="card-body">
                    @php($assignments = $user->exists ? $user->facultyAssignments->pluck('role_id', 'faculty_id')->all() : [])
                    @foreach($faculties as $faculty)
                        <x-ui.form-field :label="$faculty->translated('name').' ('.$faculty->code.')'" class="mb-3">
                            <select name="faculty_roles[{{ $faculty->id }}]" class="form-select form-select-sm">
                                <option value="">— {{ __('cms.ui.no_access') }} —</option>
                                @foreach($facultyRoles as $role)
                                    <option value="{{ $role->id }}" @selected((int) old('faculty_roles.'.$faculty->id, $assignments[$faculty->id] ?? 0) === $role->id)>
                                        {{ $role->translated('display_name') }}
                                    </option>
                                @endforeach
                            </select>
                        </x-ui.form-field>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="msa-action-bar">
        <x-ui.button variant="secondary" :href="route('admin.users.index')">{{ __('cms.actions.cancel') }}</x-ui.button>
        <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
    </div>
</form>
@endsection
