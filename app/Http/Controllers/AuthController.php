<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Handles registration, login, logout, and profile updates. */
class AuthController extends Controller
{
    public function showRegisterForm()
    {
        abort_if(User::query()->exists(), 404);

        return view('auth.register');
    }

    public function register(Request $request)
    {
        abort_if(User::query()->exists(), 404);

        $field = $request->validate([
            'name' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);
        $user = DB::transaction(function () use ($field) {
            abort_if(User::query()->lockForUpdate()->first(), 404);

            return User::create($field + [
                'is_admin' => true,
                'is_active' => true,
                'permissions' => [],
            ]);
        }, 3);
        Auth::login($user);

        return redirect()->intended($user->landingUrl());
    }

    public function showLoginForm()
    {
        $registrationOpen = ! \Illuminate\Support\Facades\Schema::hasTable('users') || ! User::query()->exists();

        return view('auth.login', compact('registrationOpen'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $credentials['is_active'] = true;
        $remember = $request->has('remember');
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->with('error', 'Invalid email or password');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();

        return redirect('/');
    }

    public function editProfile()
    {
        return view('auth.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }
}
