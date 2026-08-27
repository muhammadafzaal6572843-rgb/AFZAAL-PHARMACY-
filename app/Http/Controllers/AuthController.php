<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->can('view dashboard')) {
                return redirect()->route('dashboard');
            }
            if (Auth::user()->can('access pos')) {
                return redirect()->route('pos.index');
            }
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Mandatory Password Re-entry: Do not store long-term remember cookies
        // Every system/browser restart forces password login for all roles
        if (Auth::attempt($credentials, false)) {
            if (Auth::user()->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is pending admin approval or has been deactivated.']);
            }
            $request->session()->regenerate();

            // Auto-start active shift for cashier/user if none exists
            $user = Auth::user();
            $hasActiveShift = \App\Models\Shift::where('user_id', $user->id)->where('status', 'active')->exists();
            if (!$hasActiveShift) {
                \App\Models\Shift::create([
                    'user_id'            => $user->id,
                    'start_time'         => now(),
                    'starting_cash'      => 0,
                    'status'             => 'active',
                    'total_sales'        => 0,
                    'total_transactions' => 0,
                ]);
            }

            if (!Auth::user()->can('view dashboard') && Auth::user()->can('access pos')) {
                return redirect()->route('pos.index');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return redirect()->route('login')->with('error', 'Public registration is disabled. Please contact Super Admin to create a new account.');
    }

    public function register(Request $request)
    {
        return redirect()->route('login')->with('error', 'Public registration is disabled. Please contact Super Admin to create a new account.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match our records.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Your password has been updated successfully!');
    }

    public function showVerifyOtp(Request $request)
    {
        $email = $request->get('email', '');
        return view('auth.verify_otp', compact('email'));
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|exists:users,email',
            'otp_code' => 'required|string|size:6',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->otp_code !== $request->otp_code) {
            return back()->withErrors(['otp_code' => 'Invalid OTP Verification Code. Please check with your Super Admin.'])->withInput();
        }

        // Update password if provided, clear OTP code, set status to active
        $updateData = [
            'status'   => 'active',
            'otp_code' => null,
        ];
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        Auth::login($user);
        $request->session()->regenerate();

        if (!$user->can('view dashboard') && $user->can('access pos')) {
            return redirect()->route('pos.index')->with('success', 'Account verified and activated successfully!');
        }

        return redirect()->route('dashboard')->with('success', 'Account verified and activated successfully!');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            $activeShift = \App\Models\Shift::where('user_id', Auth::id())->where('status', 'active')->first();
            if ($activeShift) {
                $salesQuery = \App\Models\Sale::where('user_id', $activeShift->user_id)
                    ->whereBetween('created_at', [$activeShift->start_time, now()]);
                $activeShift->update([
                    'end_time'           => now(),
                    'total_sales'        => $salesQuery->sum('grand_total'),
                    'total_transactions' => $salesQuery->count(),
                    'status'             => 'closed',
                    'notes'              => ($activeShift->notes ? $activeShift->notes . "\n" : '') . 'Auto-closed on logout',
                ]);
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
