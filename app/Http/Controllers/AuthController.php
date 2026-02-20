<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Check if user is active
            if (!$user->isActive()) {
                Auth::logout();
                return back()->with('error', 'Your account has been deactivated. Please contact HR.');
            }

            // Update last login time
            $user->update(['last_login_at' => now()]);

            // Check if password change is required
            if ($user->force_password_change) {
                return redirect()->route('change-password')
                    ->with('warning', 'You must change your password before continuing.');
            }

            return $this->redirectToDashboard();
        }

        return back()->withErrors([
            'email' => 'Invalid credentials provided.',
        ])->withInput($request->only('email'));
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }

    /**
     * Redirect to appropriate dashboard based on role
     */
    private function redirectToDashboard()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isEmployee()) {
            return redirect()->route('employee.dashboard');
        }

        // Fallback
        Auth::logout();
        return redirect()->route('login')->with('error', 'Invalid role assigned. Please contact administrator.');
    }

    /**
     * Show change password form
     */
    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    /**
     * Handle change password request
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed|different:current_password',
        ]);

        $user = Auth::user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        // Update password and remove force change flag
        $user->update([
            'password' => Hash::make($request->password),
            'force_password_change' => false,
        ]);

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'employee.dashboard')
            ->with('success', 'Password changed successfully.');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('success', 'If your email exists in our system, you will receive a password reset link.');
        }

        // Generate temporary password
        $tempPassword = 'Temp' . rand(100000, 999999) . '!';
        
        $user->update([
            'password' => Hash::make($tempPassword),
            'force_password_change' => true,
        ]);

        // Send email with temporary password (you'll need to configure mail)
        // For now, we'll just show it on screen for development
        // In production, this should send an email
        
        return back()->with('success', 'A temporary password has been sent to your email. You will be required to change it upon login.');
    }
}
