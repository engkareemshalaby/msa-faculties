<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function __construct(
        private readonly TotpService $totp,
        private readonly ActivityLogger $logger
    ) {}

    public function show(): View|RedirectResponse
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.two-factor');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:32'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $code = trim((string) $request->input('code'));

        $secret = (string) $user->two_factor_secret;
        $valid = $this->totp->verify($secret, $code);

        if (! $valid) {
            $recoveryCodes = (array) ($user->two_factor_recovery_codes ?? []);
            $index = array_search(strtoupper($code), $recoveryCodes, true);
            if ($index !== false) {
                unset($recoveryCodes[$index]);
                $user->two_factor_recovery_codes = array_values($recoveryCodes);
                $user->save();
                $valid = true;
            }
        }

        if (! $valid) {
            return back()->withErrors(['code' => __('cms.auth.invalid_two_factor')]);
        }

        $request->session()->put('two_factor_verified', true);
        $this->logger->log('two_factor_verified', $user, 'User verified two-factor challenge');

        return redirect()->intended(route('admin.dashboard'));
    }
}
