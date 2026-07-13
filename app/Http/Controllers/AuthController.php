<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('pages.login');
    }

    public function showSignupForm()
    {
        return view('pages.signup');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $count = User::count();
        $role = ($count === 0) ? User::ROLE_ADMIN : User::ROLE_CLIENT;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'status' => User::STATUS_ACTIVE,
        ]);

        event(new \App\Events\UserCreated($user, $request->password));

        if ($role === User::ROLE_CLIENT) {
            Client::updateOrCreate(
                ['email' => $user->email],
                [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'portal_access_status' => 'Active',
                ]
            );
        }

        Auth::login($user);

        $redirect = route($this->dashboardRouteName($user));

        return redirect($redirect)->with('success', 'Registration successful! Welcome to the CRM.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            if ($user instanceof User && !$user->isActive()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account is inactive. Please contact the administrator.',
                ])->onlyInput('email');
            }

            $redirect = route($this->dashboardRouteName($user));

            return redirect()->intended($redirect);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showForgotPasswordForm()
    {
        return view('pages.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPasswordForm(Request $request, string $token = null)
    {
        return view('pages.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function dashboardRouteName(User $user): string
    {
        return match ($user->role) {
            User::ROLE_ADMIN => 'dashboards.admin',
            User::ROLE_PROJECT_MANAGER => 'dashboards.project_manager',
            User::ROLE_SITE_MANAGER => 'dashboards.site_manager',
            User::ROLE_ACCOUNTANT => 'dashboards.accountant',
            User::ROLE_EMPLOYEE => 'dashboards.employee',
            User::ROLE_CLIENT => 'client.portal',
            default => 'login',
        };
    }
}
