@extends('layouts.admin')

@section('title', __('cms.nav.settings'))
@section('page_title', __('cms.nav.settings'))
@section('page_subtitle', __('cms.modules.settings_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.settings') }} @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card">
            <div class="list-group list-group-flush">
                @foreach($tabs as $tab)
                    <a href="{{ route('admin.settings.index', ['tab' => $tab]) }}"
                       class="list-group-item list-group-item-action small fw-semibold {{ $activeTab === $tab ? 'active' : '' }}">
                        {{ __('cms.settings_tabs.'.$tab) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">{{ __('cms.settings_tabs.'.$activeTab) }}</h3>
                <span class="badge text-bg-light border small">
                    Scope: {{ $faculty ? $faculty->translated('name') : 'Global University' }}
                </span>
            </div>
            <div class="card-body">
                @if($activeTab === 'advanced')
                    <h6 class="fw-bold mb-3">System Health & Diagnostics</h6>
                    <div class="row g-3 small">
                        @foreach($health as $label => $value)
                            <div class="col-md-4">
                                <div class="p-3 rounded border bg-body-tertiary d-flex justify-content-between align-items-center">
                                    <span class="text-muted text-uppercase">{{ str_replace('_', ' ', $label) }}</span>
                                    <strong class="font-monospace">
                                        @if(is_bool($value))
                                            <span class="badge {{ $value ? 'badge-status-published' : 'badge-status-archived' }}">{{ $value ? 'YES' : 'NO' }}</span>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif($activeTab === 'seo')
                    <p class="small text-muted">Manage bilingual SEO defaults, robots.txt, dynamic sitemaps, and redirects in the dedicated SEO Center.</p>
                    <a href="{{ route('admin.seo.index') }}" class="btn btn-primary btn-sm">{{ __('cms.nav.seo') }}</a>
                @elseif($activeTab === 'analytics')
                    <p class="small text-muted">Configure encrypted GA4, Google Search Console, GTM, Meta Pixel, TikTok Pixel, and Clarity integrations in the Analytics Center.</p>
                    <a href="{{ route('admin.analytics.index') }}" class="btn btn-primary btn-sm">{{ __('cms.nav.analytics') }}</a>
                @else
                    <form method="POST" action="{{ route('admin.settings.update', $activeTab) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="scope" value="{{ $faculty && ! auth()->user()->hasGlobalAccess() ? 'faculty' : ($faculty ? 'faculty' : 'global') }}">

                        @if($activeTab === 'general')
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Institution Name (EN)</label>
                                <input type="text" name="settings[institution_name_en]" value="{{ $globalValues['general.institution_name_en'] ?? '' }}" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Institution Name (AR)</label>
                                <input type="text" name="settings[institution_name_ar]" value="{{ $globalValues['general.institution_name_ar'] ?? '' }}" class="form-control" dir="rtl">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Support Email</label>
                                <input type="email" name="settings[support_email]" value="{{ $globalValues['general.support_email'] ?? '' }}" class="form-control">
                            </div>
                        @elseif($activeTab === 'appearance')
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">{{ __('cms.fields.primary_color') }}</label>
                                    <input type="color" name="settings[primary_color]" value="{{ $globalValues['appearance.primary_color'] ?? '#0B1F3A' }}" class="form-control form-control-color w-100">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">{{ __('cms.fields.secondary_color') }}</label>
                                    <input type="color" name="settings[secondary_color]" value="{{ $globalValues['appearance.secondary_color'] ?? '#C8A45D' }}" class="form-control form-control-color w-100">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Default Theme</label>
                                    <select name="settings[default_theme]" class="form-select">
                                        <option value="light" @selected(($globalValues['appearance.default_theme'] ?? 'light') === 'light')>Light</option>
                                        <option value="dark" @selected(($globalValues['appearance.default_theme'] ?? 'light') === 'dark')>Dark</option>
                                    </select>
                                </div>
                            </div>
                        @elseif($activeTab === 'localization')
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Default Platform Locale</label>
                                <select name="settings[default_locale]" class="form-select">
                                    <option value="en" @selected(($globalValues['localization.default_locale'] ?? 'en') === 'en')>English (LTR)</option>
                                    <option value="ar" @selected(($globalValues['localization.default_locale'] ?? 'en') === 'ar')>العربية (RTL)</option>
                                </select>
                            </div>
                        @elseif($activeTab === 'email')
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">SMTP Host</label>
                                    <input type="text" name="settings[smtp_host]" value="{{ $globalValues['email.smtp_host'] ?? '' }}" class="form-control" placeholder="smtp.office365.com">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">SMTP Port</label>
                                    <input type="number" name="settings[smtp_port]" value="{{ $globalValues['email.smtp_port'] ?? '587' }}" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Encryption</label>
                                    <select name="settings[smtp_encryption]" class="form-select">
                                        <option value="tls">TLS</option>
                                        <option value="ssl">SSL</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">SMTP Username</label>
                                    <input type="text" name="settings[smtp_username]" value="{{ $globalValues['email.smtp_username'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">SMTP Password (Encrypted)</label>
                                    <input type="password" name="settings[smtp_password]" class="form-control" placeholder="{{ !empty($encryptedFlags['email.smtp_password']) ? '•••••••• (Saved — leave blank to keep)' : '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">From Address</label>
                                    <input type="email" name="settings[from_address]" value="{{ $globalValues['email.from_address'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">From Name</label>
                                    <input type="text" name="settings[from_name]" value="{{ $globalValues['email.from_name'] ?? 'MSA University CMS' }}" class="form-control">
                                </div>
                            </div>
                        @elseif($activeTab === 'media')
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Maximum Upload Limit (KB)</label>
                                    <input type="number" name="settings[max_upload_kb]" value="{{ $globalValues['media.max_upload_kb'] ?? 15360 }}" class="form-control" min="512" max="102400">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Automatic WebP Generation</label>
                                    <select name="settings[generate_webp]" class="form-select">
                                        <option value="1" @selected(($globalValues['media.generate_webp'] ?? '1') == '1')>Enabled</option>
                                        <option value="0" @selected(($globalValues['media.generate_webp'] ?? '1') == '0')>Disabled</option>
                                    </select>
                                </div>
                            </div>
                        @elseif($activeTab === 'security')
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Require 2FA for Administrators</label>
                                    <select name="settings[require_2fa_for_admins]" class="form-select">
                                        <option value="0" @selected(($globalValues['security.require_2fa_for_admins'] ?? '0') == '0')>Optional</option>
                                        <option value="1" @selected(($globalValues['security.require_2fa_for_admins'] ?? '0') == '1')>Required</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Session Lifetime (Minutes)</label>
                                    <input type="number" name="settings[session_lifetime_minutes]" value="{{ $globalValues['security.session_lifetime_minutes'] ?? 120 }}" class="form-control" min="15" max="1440">
                                </div>
                            </div>
                        @elseif($activeTab === 'maintenance')
                            @if($faculty)
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="faculty_maintenance_mode" value="1" id="fm_mode" @checked($faculty->maintenance_mode)>
                                    <label class="form-check-label fw-semibold small" for="fm_mode">Enable Maintenance Mode for {{ $faculty->translated('name') }}</label>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small">Maintenance Message (EN)</label>
                                    <input type="text" name="faculty_maintenance_message_en" value="{{ $faculty->maintenance_message_en }}" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small">Maintenance Message (AR)</label>
                                    <input type="text" name="faculty_maintenance_message_ar" value="{{ $faculty->maintenance_message_ar }}" class="form-control" dir="rtl">
                                </div>
                            @else
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Global Maintenance Mode</label>
                                    <select name="settings[global_maintenance_mode]" class="form-select">
                                        <option value="0" @selected(($globalValues['maintenance.global_maintenance_mode'] ?? '0') == '0')>Disabled</option>
                                        <option value="1" @selected(($globalValues['maintenance.global_maintenance_mode'] ?? '0') == '1')>Enabled</option>
                                    </select>
                                </div>
                            @endif
                        @elseif($activeTab === 'integrations')
                            <p class="small text-muted mb-3">Configure institutional social links and safe third-party API endpoints. Arbitrary executable script injection is intentionally disallowed for security.</p>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">University Facebook URL</label>
                                    <input type="url" name="settings[social_facebook]" value="{{ $globalValues['integrations.social_facebook'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">University LinkedIn URL</label>
                                    <input type="url" name="settings[social_linkedin]" value="{{ $globalValues['integrations.social_linkedin'] ?? '' }}" class="form-control">
                                </div>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary">{{ __('cms.actions.save') }}</button>
                    </form>

                    @if($activeTab === 'email' && auth()->user()->hasPermission('settings.manage_settings'))
                        <hr class="my-4">
                        <h6 class="fw-bold mb-2">SMTP Connection Verification</h6>
                        <form method="POST" action="{{ route('admin.settings.email.test') }}" class="d-flex gap-2" style="max-width:460px;">
                            @csrf
                            <input type="email" name="test_email" class="form-control form-control-sm" value="{{ auth()->user()->email }}" required>
                            <button type="submit" class="btn btn-sm btn-gold text-nowrap">{{ __('cms.actions.test_connection') }}</button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
