<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

/**
 * SIMPLIFIED AUTHENTICATION CONTROLLER
 * All auth features in ONE file for easier understanding
 */
class AuthController extends Controller
{
    // ============================================
    // REGISTRATION
    // ============================================
    
    public function showRegister()
    {
        return view('register');
    }
    
    /**
     * DEMO POINT 1: PASSWORD HASHING
     * Location: LINE 25
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // ← PASSWORD HASHING (DEMO POINT 1)
            'role' => 'user',
        ]);
        
        return redirect('/login')->with('success', 'Account created! Please login.');
    }
    
    // ============================================
    // LOGIN
    // ============================================
    
    public function showLogin()
    {
        return view('login');
    }
    
    /**
     * DEMO POINT 2: SQL INJECTION PREVENTION
     * Location: LINE 45
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        // SQL INJECTION PREVENTION: Using Eloquent ORM
        $user = User::where('email', $request->email)->first(); // ← SAFE (DEMO POINT 2)
        
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials']);
        }
        
        // Check if 2FA is enabled
        if ($user->two_factor_enabled) {
            session(['2fa_user_id' => $user->id]);
            return redirect('/2fa-verify');
        }
        
        Auth::login($user);
        return redirect('/dashboard');
    }
    
    // ============================================
    // DASHBOARD
    // ============================================
    
    public function dashboard()
    {
        return view('dashboard', [
            'user' => Auth::user(),
            'is_admin' => Auth::user()->role === 'admin'
        ]);
    }
    
    // ============================================
    // ADMIN PANEL
    // ============================================
    
    public function admin()
    {
        $users = User::all();
        return view('admin', compact('users'));
    }
    
    // ============================================
    // LOGOUT
    // ============================================
    
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
    
    // ============================================
    // TWO-FACTOR AUTHENTICATION (2FA)
    // ============================================
    
    /**
     * DEMO POINT 3: 2FA SECRET GENERATION
     * Location: LINE 120
     */
    public function enable2FA()
    {
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey(); // ← 2FA SECRET (DEMO POINT 3)
        
        Auth::user()->update([
            'two_factor_secret' => encrypt($secret)
        ]);
        
        $qrCode = $google2fa->getQRCodeUrl(
            'Simple Secure App',
            Auth::user()->email,
            $secret
        );
        
        return view('2fa-setup', [
            'qrCode' => $qrCode,
            'secret' => $secret
        ]);
    }
    
    /**
     * DEMO POINT 4: 2FA CODE VERIFICATION
     * Location: LINE 140
     */
    public function verify2FA(Request $request)
    {
        $request->validate(['code' => 'required|size:6']);
        
        $user = Auth::check() ? Auth::user() : User::find(session('2fa_user_id'));
        $google2fa = new Google2FA();
        $secret = decrypt($user->two_factor_secret);
        
        $valid = $google2fa->verifyKey($secret, $request->code); // ← 2FA VERIFY (DEMO POINT 4)
        
        if (!$valid) {
            return back()->withErrors(['code' => 'Invalid code']);
        }
        
        if (!$user->two_factor_enabled) {
            $user->update(['two_factor_enabled' => true]);
            return redirect('/dashboard')->with('success', '2FA enabled!');
        }
        
        Auth::login($user);
        session()->forget('2fa_user_id');
        return redirect('/dashboard');
    }
    
    public function disable2FA()
    {
        Auth::user()->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null
        ]);
        
        return redirect('/dashboard')->with('success', '2FA disabled');
    }
}
