<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Display login page.
    public function showLogin()
    {
        return view('auth.login');
    }

    // Process login.
    
    
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    if (!Auth::attempt($credentials)) {
        throw ValidationException::withMessages([
            'email' => 'The email or password is incorrect.',
        ]);
    }

    $request->session()->regenerate();

    // Remove any previously saved redirect URL.
    $request->session()->forget('url.intended');

    // Always open the normal Courses webpage.
    return redirect()->route('courses.index');
}


    // Display registration page.
    public function showRegister()
    {
        return view('auth.register');
    }

    // Process registration.
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // New registrations always receive the normal user role.
        // The role is never accepted from the registration form.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Registration successful!');
    }

    // Process logout.
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have logged out successfully.');
    }
}