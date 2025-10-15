<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        // dd('here');
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    
    public function login(Request $request)
{
    // Validate the form data
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    // Attempt to log the user in
    if (Auth::attempt($credentials, $request->remember)) {
        $user = Auth::user();

        // Redirect based on user function
        if ($user->role === 'Administrator') {
            return redirect()->intended('/missions')->with('success', 'Welcome back, ' . $user->name . '!');
        } elseif ($user->role === 'Teacher') {
        //   dd('here');
            return redirect()->intended('/teacher')->with('success', 'Welcome back, ' . $user->name . '!');
        }
         elseif ($user->role === 'Destination') {
            return redirect()->intended('/missions')->with('success', 'Welcome back, ' . $user->name . '!');
        }
        elseif ($user->role === 'Daf') {
            return redirect()->intended('/missions')->with('success', 'Welcome back, ' . $user->name . '!');
        }
         elseif ($user->role === 'Coporo') {
            return redirect()->intended('/missions')->with('success', 'Welcome back, ' . $user->name . '!');
        } 
         elseif ($user->role === 'Supervisor') {
            return redirect()->intended('/missions')->with('success', 'Welcome back, ' . $user->name . '!');
        } 
         else {
            // default fallback if no match
            return redirect()->intended('/')->with('success', 'Welcome back, ' . $user->name . '!');
        }
    }

    // If unsuccessful, redirect back with error
    return redirect()->back()->withInput($request->only('email', 'remember'))
        ->withErrors(['email' => 'These credentials do not match our records.']);
}

    /**
     * Log the user out
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('status', 'You have been logged out successfully.');
    }
}