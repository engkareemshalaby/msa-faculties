<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FacultySetting;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly ActivityLogger $logger
    ) {}

    public function index(Request $request): View
    {
        $tabs = config('cms.settings_tabs', ['general']);
        $activeTab = in_array($request->query('tab'), $tabs, true) ? (string) $request->query('tab') : 'general';
        $faculty = $this->tenantContext->faculty();

        $globalValues = SystemSetting::query()->get()->mapWithKeys(fn (SystemSetting $s): array => [
            $s->group.'.'.$s->key => $s->is_encrypted ? '' : $s->decodedValue(),
        ])->all();

        $encryptedFlags = SystemSetting::query()->where('is_encrypted', true)->get()
            ->mapWithKeys(fn (SystemSetting $s): array => [$s->group.'.'.$s->key => ! empty($s->value)])->all();

        $facultyValues = $faculty
            ? FacultySetting::query()->where('faculty_id', $faculty->id)->get()->mapWithKeys(fn (FacultySetting $s): array => [
                $s->group.'.'.$s->key => $s->is_encrypted ? '' : $s->decodedValue(),
            ])->all()
            : [];

        $health = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'db_connection' => (string) config('database.default'),
            'db_connected' => $this->checkDatabaseHealth(),
            'cache_driver' => (string) config('cache.default'),
            'queue_driver' => (string) config('queue.default'),
            'gd_loaded' => extension_loaded('gd'),
            'webp_supported' => function_exists('imagewebp'),
            'storage_writable' => is_writable(storage_path('app/public')),
            'app_env' => (string) config('app.env'),
            'app_debug' => (bool) config('app.debug'),
        ];

        return view('admin.settings.index', [
            'tabs' => $tabs,
            'activeTab' => $activeTab,
            'faculty' => $faculty,
            'globalValues' => $globalValues,
            'facultyValues' => $facultyValues,
            'encryptedFlags' => $encryptedFlags,
            'health' => $health,
        ]);
    }

    public function update(Request $request, string $tab): RedirectResponse
    {
        $tabs = config('cms.settings_tabs', []);
        if (! in_array($tab, $tabs, true)) {
            abort(404);
        }

        /** @var User $user */
        $user = Auth::user();
        $scope = (string) $request->input('scope', 'global');
        $faculty = $this->tenantContext->faculty();

        if ($scope === 'global' && ! $user->hasGlobalAccess()) {
            abort(403, __('cms.errors.forbidden'));
        }

        $settings = (array) $request->input('settings', []);
        $encryptedKeys = ['smtp_password', 'mail_password', 'api_secret', 'webhook_secret'];

        if ($tab === 'maintenance' && $scope === 'faculty' && $faculty) {
            $faculty->update([
                'maintenance_mode' => $request->boolean('faculty_maintenance_mode'),
                'maintenance_message_en' => $request->input('faculty_maintenance_message_en'),
                'maintenance_message_ar' => $request->input('faculty_maintenance_message_ar'),
            ]);
            $this->logger->log('faculty_maintenance_updated', $faculty, 'Updated faculty maintenance mode', null, [
                'maintenance_mode' => $faculty->maintenance_mode,
            ], $faculty->id);

            return redirect()->route('admin.settings.index', ['tab' => $tab])
                ->with('success', __('cms.messages.settings_saved'));
        }

        foreach ($settings as $key => $rawValue) {
            $cleanKey = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string) $key) ?? '';
            if ($cleanKey === '') {
                continue;
            }

            $isEncrypted = in_array($cleanKey, $encryptedKeys, true);
            if ($isEncrypted && ($rawValue === null || trim((string) $rawValue) === '')) {
                continue;
            }

            $storedValue = $isEncrypted
                ? Crypt::encryptString((string) $rawValue)
                : (is_array($rawValue) ? json_encode($rawValue) : (string) $rawValue);

            if ($scope === 'faculty' && $faculty) {
                FacultySetting::query()->updateOrCreate(
                    ['faculty_id' => $faculty->id, 'group' => $tab, 'key' => $cleanKey],
                    ['value' => $storedValue, 'is_encrypted' => $isEncrypted]
                );
            } else {
                SystemSetting::query()->updateOrCreate(
                    ['group' => $tab, 'key' => $cleanKey],
                    ['value' => $storedValue, 'type' => is_bool($rawValue) ? 'boolean' : 'string', 'is_encrypted' => $isEncrypted]
                );
            }
        }

        $this->logger->log('settings_updated', $faculty, 'Updated '.$scope.' settings tab: '.$tab, null, $settings, $faculty?->id);

        return redirect()->route('admin.settings.index', ['tab' => $tab])
            ->with('success', __('cms.messages.settings_saved'));
    }

    public function testEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'test_email' => ['required', 'email'],
        ]);

        try {
            $this->applyRuntimeSmtpConfig();
            Mail::raw(
                'This is a connection verification email sent from the MSA University Faculties CMS.',
                function ($message) use ($validated): void {
                    $message->to($validated['test_email'])
                        ->subject('MSA Faculties CMS — SMTP Test Connection');
                }
            );
            $this->logger->log('email_test_sent', null, 'Dispatched test email to '.$validated['test_email']);

            return redirect()->route('admin.settings.index', ['tab' => 'email'])
                ->with('success', __('cms.messages.email_test_sent', ['email' => $validated['test_email']]));
        } catch (\Throwable $e) {
            return redirect()->route('admin.settings.index', ['tab' => 'email'])
                ->with('error', __('cms.messages.email_test_failed', ['error' => $e->getMessage()]));
        }
    }

    private function applyRuntimeSmtpConfig(): void
    {
        $mailSettings = SystemSetting::query()->where('group', 'email')->get()->keyBy('key');
        if ($mailSettings->has('smtp_host') && ! empty($mailSettings['smtp_host']->value)) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $mailSettings['smtp_host']->decodedValue(),
                'mail.mailers.smtp.port' => (int) ($mailSettings['smtp_port']->decodedValue() ?: 587),
                'mail.mailers.smtp.username' => $mailSettings['smtp_username']->decodedValue() ?? null,
                'mail.mailers.smtp.password' => $mailSettings['smtp_password']->decodedValue() ?? null,
                'mail.from.address' => $mailSettings['from_address']->decodedValue() ?: config('mail.from.address'),
                'mail.from.name' => $mailSettings['from_name']->decodedValue() ?: config('mail.from.name'),
            ]);
        }
    }

    private function checkDatabaseHealth(): bool
    {
        try {
            DB::connection()->getPdo();

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
