@extends('layouts.admin')

@section('title', __('cms.nav.settings'))
@section('page_title', __('cms.nav.settings'))
@section('page_subtitle', __('cms.modules.settings_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.settings') }}</span> @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card p-2">
            <div class="d-flex flex-column gap-1">
                @foreach($tabs as $tab)
                    <a href="{{ route('admin.settings.index', ['tab' => $tab]) }}"
                       class="px-3 py-2 rounded small fw-medium {{ $activeTab === $tab ? 'bg-primary text-white' : 'text-body' }}">
                        {{ __('cms.settings_tabs.'.$tab) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ __('cms.settings_tabs.'.$activeTab) }}</h2>
                <span class="msa-faculty-chip">{{ $faculty ? $faculty->translated('name') : __('cms.ui.scope_global') }}</span>
            </div>
            <div class="card-body">
                @if($activeTab === 'advanced')
                    <h3 class="h6 fw-semibold mb-3">{{ __('cms.ui.system_health') }}</h3>
                    <div class="row g-3 small">
                        @foreach($health as $label => $value)
                            <div class="col-md-4">
                                <div class="p-3 rounded border bg-body-tertiary d-flex justify-content-between align-items-center">
                                    <span class="text-muted text-uppercase" style="font-size:0.72rem;">{{ str_replace('_', ' ', $label) }}</span>
                                    <strong class="font-monospace">
                                        @if(is_bool($value))
                                            <x-ui.status-badge :status="$value ? 'active' : 'archived'" :label="$value ? __('cms.ui.on') : __('cms.ui.off')" />
                                        @else
                                            {{ $value }}
                                        @endif
                                    </strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif($activeTab === 'seo')
                    <p class="small text-muted mb-3">{{ __('cms.modules.seo_subtitle') }}</p>
                    <x-ui.button variant="primary" size="sm" :href="route('admin.seo.index')">{{ __('cms.nav.seo') }}</x-ui.button>
                @elseif($activeTab === 'analytics')
                    <p class="small text-muted mb-3">{{ __('cms.modules.analytics_subtitle') }}</p>
                    <x-ui.button variant="primary" size="sm" :href="route('admin.analytics.index')">{{ __('cms.nav.analytics') }}</x-ui.button>
                @else
                    <form method="POST" action="{{ route('admin.settings.update', $activeTab) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="scope" value="{{ $faculty ? 'faculty' : 'global' }}">

                        @if($activeTab === 'general')
                            <x-ui.form-field :label="__('cms.fields.name_en')">
                                <input type="text" name="settings[institution_name_en]" value="{{ $globalValues['general.institution_name_en'] ?? '' }}" class="form-control">
                            </x-ui.form-field>
                            <x-ui.form-field :label="__('cms.fields.name_ar')">
                                <input type="text" name="settings[institution_name_ar]" value="{{ $globalValues['general.institution_name_ar'] ?? '' }}" class="form-control" dir="rtl">
                            </x-ui.form-field>
                            <x-ui.form-field :label="__('cms.fields.email')">
                                <input type="email" name="settings[support_email]" value="{{ $globalValues['general.support_email'] ?? '' }}" class="form-control">
                            </x-ui.form-field>
                        @elseif($activeTab === 'appearance')
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <x-ui.form-field :label="__('cms.fields.primary_color')">
                                        <input type="color" name="settings[primary_color]" value="{{ $globalValues['appearance.primary_color'] ?? '#0B172A' }}" class="form-control form-control-color w-100">
                                    </x-ui.form-field>
                                </div>
                                <div class="col-md-4">
                                    <x-ui.form-field :label="__('cms.fields.secondary_color')">
                                        <input type="color" name="settings[secondary_color]" value="{{ $globalValues['appearance.secondary_color'] ?? '#C5A56D' }}" class="form-control form-control-color w-100">
                                    </x-ui.form-field>
                                </div>
                                <div class="col-md-4">
                                    <x-ui.form-field :label="__('cms.fields.theme')">
                                        <select name="settings[default_theme]" class="form-select">
                                            <option value="light" @selected(($globalValues['appearance.default_theme'] ?? 'light') === 'light')>Light</option>
                                            <option value="dark" @selected(($globalValues['appearance.default_theme'] ?? 'light') === 'dark')>Dark</option>
                                        </select>
                                    </x-ui.form-field>
                                </div>
                            </div>
                        @elseif($activeTab === 'localization')
                            <x-ui.form-field :label="__('cms.fields.locale')">
                                <select name="settings[default_locale]" class="form-select">
                                    <option value="en" @selected(($globalValues['localization.default_locale'] ?? 'en') === 'en')>{{ __('cms.ui.english') }} (LTR)</option>
                                    <option value="ar" @selected(($globalValues['localization.default_locale'] ?? 'en') === 'ar')>{{ __('cms.ui.arabic') }} (RTL)</option>
                                </select>
                            </x-ui.form-field>
                        @elseif($activeTab === 'email')
                            <div class="row g-3 mb-3">
                                <div class="col-md-6"><x-ui.form-field label="SMTP Host"><input type="text" name="settings[smtp_host]" value="{{ $globalValues['email.smtp_host'] ?? '' }}" class="form-control" placeholder="smtp.office365.com"></x-ui.form-field></div>
                                <div class="col-md-3"><x-ui.form-field label="SMTP Port"><input type="number" name="settings[smtp_port]" value="{{ $globalValues['email.smtp_port'] ?? '587' }}" class="form-control"></x-ui.form-field></div>
                                <div class="col-md-3"><x-ui.form-field label="Encryption"><select name="settings[smtp_encryption]" class="form-select"><option value="tls">TLS</option><option value="ssl">SSL</option></select></x-ui.form-field></div>
                                <div class="col-md-6"><x-ui.form-field label="SMTP Username"><input type="text" name="settings[smtp_username]" value="{{ $globalValues['email.smtp_username'] ?? '' }}" class="form-control"></x-ui.form-field></div>
                                <div class="col-md-6"><x-ui.form-field label="SMTP Password"><input type="password" name="settings[smtp_password]" class="form-control" placeholder="{{ !empty($encryptedFlags['email.smtp_password']) ? __('cms.ui.encrypted_placeholder') : '' }}"></x-ui.form-field></div>
                                <div class="col-md-6"><x-ui.form-field label="From Address"><input type="email" name="settings[from_address]" value="{{ $globalValues['email.from_address'] ?? '' }}" class="form-control"></x-ui.form-field></div>
                                <div class="col-md-6"><x-ui.form-field label="From Name"><input type="text" name="settings[from_name]" value="{{ $globalValues['email.from_name'] ?? 'MSA University CMS' }}" class="form-control"></x-ui.form-field></div>
                            </div>
                        @elseif($activeTab === 'media')
                            <div class="row g-3 mb-3">
                                <div class="col-md-6"><x-ui.form-field label="Max Upload Size (KB)"><input type="number" name="settings[max_upload_kb]" value="{{ $globalValues['media.max_upload_kb'] ?? 15360 }}" class="form-control" min="512" max="102400"></x-ui.form-field></div>
                                <div class="col-md-6"><x-ui.form-field label="WebP Optimization"><select name="settings[generate_webp]" class="form-select"><option value="1" @selected(($globalValues['media.generate_webp'] ?? '1') == '1')>{{ __('cms.status.enabled') }}</option><option value="0" @selected(($globalValues['media.generate_webp'] ?? '1') == '0')>{{ __('cms.status.disabled') }}</option></select></x-ui.form-field></div>
                            </div>
                        @elseif($activeTab === 'security')
                            <div class="row g-3 mb-3">
                                <div class="col-md-6"><x-ui.form-field :label="__('cms.auth.two_factor_title')"><select name="settings[require_2fa_for_admins]" class="form-select"><option value="0" @selected(($globalValues['security.require_2fa_for_admins'] ?? '0') == '0')>{{ __('cms.ui.optional') }}</option><option value="1" @selected(($globalValues['security.require_2fa_for_admins'] ?? '0') == '1')>{{ __('cms.status.enabled') }}</option></select></x-ui.form-field></div>
                                <div class="col-md-6"><x-ui.form-field label="Session Lifetime (Minutes)"><input type="number" name="settings[session_lifetime_minutes]" value="{{ $globalValues['security.session_lifetime_minutes'] ?? 120 }}" class="form-control" min="15" max="1440"></x-ui.form-field></div>
                            </div>
                        @elseif($activeTab === 'maintenance')
                            @if($faculty)
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="faculty_maintenance_mode" value="1" id="fm_mode" @checked($faculty->maintenance_mode)>
                                    <label class="form-check-label fw-semibold small" for="fm_mode">{{ __('cms.status.maintenance') }} — {{ $faculty->translated('name') }}</label>
                                </div>
                                <x-ui.form-field :label="__('cms.status.maintenance').' (EN)'"><input type="text" name="faculty_maintenance_message_en" value="{{ $faculty->maintenance_message_en }}" class="form-control"></x-ui.form-field>
                                <x-ui.form-field :label="__('cms.status.maintenance').' (AR)'"><input type="text" name="faculty_maintenance_message_ar" value="{{ $faculty->maintenance_message_ar }}" class="form-control" dir="rtl"></x-ui.form-field>
                            @else
                                <x-ui.form-field :label="__('cms.status.maintenance')">
                                    <select name="settings[global_maintenance_mode]" class="form-select">
                                        <option value="0" @selected(($globalValues['maintenance.global_maintenance_mode'] ?? '0') == '0')>{{ __('cms.status.disabled') }}</option>
                                        <option value="1" @selected(($globalValues['maintenance.global_maintenance_mode'] ?? '0') == '1')>{{ __('cms.status.enabled') }}</option>
                                    </select>
                                </x-ui.form-field>
                            @endif
                        @elseif($activeTab === 'integrations')
                            <div class="row g-3 mb-3">
                                <div class="col-md-6"><x-ui.form-field label="Facebook"><input type="url" name="settings[social_facebook]" value="{{ $globalValues['integrations.social_facebook'] ?? '' }}" class="form-control"></x-ui.form-field></div>
                                <div class="col-md-6"><x-ui.form-field label="LinkedIn"><input type="url" name="settings[social_linkedin]" value="{{ $globalValues['integrations.social_linkedin'] ?? '' }}" class="form-control"></x-ui.form-field></div>
                            </div>
                        @endif

                        <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
                    </form>

                    @if($activeTab === 'email' && auth()->user()->hasPermission('settings.manage_settings'))
                        <hr class="my-4">
                        <h3 class="h6 fw-semibold mb-2">{{ __('cms.ui.smtp_test') }}</h3>
                        <form method="POST" action="{{ route('admin.settings.email.test') }}" class="d-flex gap-2" style="max-width:460px;">
                            @csrf
                            <input type="email" name="test_email" class="form-control form-control-sm" value="{{ auth()->user()->email }}" required>
                            <x-ui.button type="submit" variant="secondary" size="sm" class="text-nowrap">{{ __('cms.actions.test_connection') }}</x-ui.button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
