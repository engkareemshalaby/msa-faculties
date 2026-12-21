<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContextController extends Controller
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function switchFaculty(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $target = (string) $request->input('faculty_id');
        $sessionKey = (string) config('tenancy.session_key', 'cms_active_faculty_id');
        $allValue = (string) config('tenancy.all_faculties_value', 'all');

        if ($target === $allValue) {
            if (! $user->hasGlobalAccess()) {
                abort(403, __('cms.errors.unauthorized_all_faculties'));
            }

            $request->session()->put($sessionKey, $allValue);
            $this->logger->log('faculty_switched', $user, 'Switched context to All Faculties view');

            return back()->with('success', __('cms.messages.faculty_switched', ['name' => __('cms.app.all_faculties')]));
        }

        $facultyId = (int) $target;
        if (! $user->canAccessFaculty($facultyId)) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }

        $faculty = Faculty::query()->findOrFail($facultyId);
        $request->session()->put($sessionKey, $faculty->id);

        $this->logger->log('faculty_switched', $faculty, 'Switched workspace context to '.$faculty->name_en, facultyId: $faculty->id);

        return back()->with('success', __('cms.messages.faculty_switched', ['name' => $faculty->translated('name')]));
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        $supported = array_keys(config('cms.supported_locales', ['en' => [], 'ar' => []]));
        if (! in_array($locale, $supported, true)) {
            abort(404);
        }

        $request->session()->put('locale', $locale);

        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            $user->forceFill(['locale' => $locale])->save();
        }

        return back()
            ->withCookie(cookie('msa_locale', $locale, 60 * 24 * 365))
            ->with('success', __('cms.messages.locale_switched'));
    }
}
