<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function scholastechStudent(): View
    {
        return view('auth.scholastech', ['isStudent' => true]);
    }

    public function scholastechFaculty(): View
    {
        return view('auth.scholastech', ['isStudent' => false]);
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
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect based on role
            if ($user->hasRole('Super Admin')) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->hasRole('Admin')) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->hasRole('Faculty')) {
                return redirect()->route('faculty.dashboard');
            } elseif ($user->hasRole('Student')) {
                return redirect()->route('student.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
