<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AboutContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        $campusImageUrl = AboutContent::where('is_active', true)->first(['image_path'])?->image_url;

        return view('auth.login', compact('campusImageUrl'));
    }

    public function scholastechStudent(): RedirectResponse
    {
        return $this->redirectToTechnopal();
    }

    public function scholastechFaculty(): RedirectResponse
    {
        return $this->redirectToTechnopal();
    }

    private function redirectToTechnopal(): RedirectResponse
    {
        $base = rtrim((string) config('services.technopal.app_url', ''), '/');

        return redirect()->away($base . '/BCCWeb/MainController');
    }

    public function gradeViewer(): View
    {
        return view('auth.scholastech', [
            'isStudent' => true,
            'pageTitle' => 'Student Grade Viewer Login',
            'brand' => 'Student Grade Viewer',
            'systemLabel' => 'Grade & Academic Records',
            'sideText' => 'Sign in to view your grades and academic records.',
            'formHeading' => 'Grade Viewer Login',
            'formSub' => 'Sign in with your student account to view your grades',
            'switchPrompt' => 'Need full student portal access?',
            'switchUrl' => route('scholastech.student'),
            'switchLabel' => 'Go to ScholasTech Student Login',
        ]);
    }

    public function login(Request $request)
    {
        $login = trim((string) ($request->input('login') ?: $request->input('email')));

        $credentials = $request->validate([
            'login' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'max:255'],
            'password' => ['required'],
        ]);

        // Technopal accounts: validate username/user code + password against TPLoginAPI.
        // Runs for the ScholasTech portal always, and for the site login when the
        // input is not an email (TP user codes are numeric, e.g. 2023119518).
        $isTpPortal = $request->input('portal') === 'scholastech';
        $looksLikeTpUser = $login !== '' && ! str_contains($login, '@');
        if (($isTpPortal || $looksLikeTpUser) && $login !== '') {
            $tp = app(\App\Services\TechnopalService::class)->validateLogin($login, $credentials['password']);

            if ($tp['success'] ?? false) {
                $tpUser = $tp['user'] ?? [];
                $tpId = (string) ($tpUser['api_id'] ?? $login);

                // Sync the TP profile into tp_users so Access Control shows real API data.
                $existingTp = \App\Models\TpUser::where('api_id', $tpId)->first();
                $tpRecord = \App\Models\TpUser::updateOrCreate(
                    ['api_id' => $tpId],
                    [
                        'name' => $tpUser['name'] ?? $existingTp?->name,
                        'email' => $tpUser['email'] ?? $existingTp?->email,
                        'role' => $existingTp?->role ?? $this->mapTpGroup($tpUser['role'] ?? null),
                        'payload' => $tpUser['payload'] ?? $existingTp?->payload ?? [],
                    ]
                );

                // Role priority: Access Control assignment > API user_group > login page default.
                $assigned = $tpRecord->role;
                $apiRole = $this->mapTpGroup($tpUser['role'] ?? null);
                $role = in_array($assigned, ['Super Admin', 'Admin', 'Faculty', 'Student'], true) ? $assigned
                    : (in_array($apiRole, ['Super Admin', 'Admin', 'Faculty', 'Student'], true) ? $apiRole
                    : ($request->input('expected_role') === 'Faculty' ? 'Faculty' : 'Student'));

                $user = \App\Models\User::where('tp_user_id', $tpId)->first();
                if (! $user) {
                    $user = \App\Models\User::create([
                        'name' => $tpUser['name'] ?? $tpId,
                        'email' => $tpUser['email'] ?? ($tpId . '@tp.local'),
                        'tp_user_id' => $tpId,
                        'password' => \Illuminate\Support\Str::random(32),
                    ]);
                }
                if (! $user->hasRole($role)) {
                    $user->syncRoles([$role]);
                }

                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                if ($isTpPortal) {
                    $tpUrl = rtrim((string) config('services.technopal.app_url', ''), '/');
                    return $tpUrl !== '' ? redirect()->away($tpUrl) : redirect()->route('student.dashboard');
                }

                // Site login: send TP users to their role's local dashboard.
                if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                    return redirect()->route('admin.dashboard');
                }
                if ($user->hasRole('Faculty')) {
                    return redirect()->route('faculty.dashboard');
                }

                return redirect()->route('student.dashboard');
            }
        }

        if ($login !== '' && Auth::attempt(['email' => $login, 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            $tpUrl = rtrim((string) config('services.technopal.app_url', ''), '/');
            $isTpPortal = $request->input('portal') === 'scholastech' && $tpUrl !== '';

            // Redirect based on role
            if ($user->hasRole('Super Admin')) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->hasRole('Admin')) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->hasRole('Faculty')) {
                return $isTpPortal ? redirect()->away($tpUrl) : redirect()->route('faculty.dashboard');
            } elseif ($user->hasRole('Student')) {
                return $isTpPortal ? redirect()->away($tpUrl) : redirect()->route('student.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    private function mapTpGroup(?string $group): ?string
    {
        $g = strtoupper((string) $group);

        return match (true) {
            str_contains($g, 'SUPER') => 'Super Admin',
            str_contains($g, 'ADMIN') => 'Admin',
            str_contains($g, 'FACULT') || str_contains($g, 'TEACH') => 'Faculty',
            str_contains($g, 'STUDENT') => 'Student',
            default => null,
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
