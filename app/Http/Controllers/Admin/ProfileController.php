<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        private readonly TotpService $totp,
        private readonly ActivityLogger $logger
    ) {}

    public function edit(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $pendingSecret = $request->session()->get('two_factor_pending_secret');
        $provisioningUri = $pendingSecret ? $this->totp->provisioningUri($user->email, $pendingSecret) : null;

        return view('admin.profile.edit', [
            'user' => $user->load('globalRoles', 'facultyAssignments.faculty', 'facultyAssignments.role'),
            'pendingSecret' => $pendingSecret,
            'provisioningUri' => $provisioningUri,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title_en' => ['nullable', 'string', 'max:120'],
            'job_title_ar' => ['nullable', 'string', 'max:120'],
            'locale' => ['required', 'in:en,ar'],
            'theme' => ['required', 'in:light,dark'],
        ]);

        $old = $user->only(array_keys($validated));
        $user->update($validated);
        $request->session()->put('locale', $user->locale);

        $this->logger->log('profile_updated', $user, 'Updated own profile', $old, $validated);

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.nav.profile')]));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user->forceFill(['password' => Hash::make((string) $request->input('password'))])->save();
        $this->logger->log('password_changed', $user, 'Changed account password');

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.fields.password')]));
    }

    public function initiateTwoFactor(Request $request): RedirectResponse
    {
        $request->session()->put('two_factor_pending_secret', $this->totp->generateSecret());

        return back();
    }

    public function confirmTwoFactor(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'digits:6']]);
        $secret = (string) $request->session()->get('two_factor_pending_secret', '');

        if ($secret === '' || ! $this->totp->verify($secret, (string) $request->input('code'))) {
            return back()->withErrors(['code' => __('cms.auth.invalid_two_factor')]);
        }

        /** @var User $user */
        $user = Auth::user();
        $recoveryCodes = $this->totp->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $recoveryCodes,
            'two_factor_confirmed_at' => now(),
        ])->save();

        $request->session()->forget('two_factor_pending_secret');
        $request->session()->put('two_factor_verified', true);

        $this->logger->log('two_factor_enabled', $user, 'Enabled TOTP two-factor authentication');

        return back()->with('success', __('cms.auth.two_factor_enabled'))->with('recovery_codes', $recoveryCodes);
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $request->validate(['current_password' => ['required', 'current_password']]);

        /** @var User $user */
        $user = Auth::user();
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $this->logger->log('two_factor_disabled', $user, 'Disabled TOTP two-factor authentication');

        return back()->with('success', __('cms.auth.two_factor_disabled'));
    }
}
