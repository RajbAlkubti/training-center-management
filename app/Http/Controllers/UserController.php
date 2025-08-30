<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
   
    public function edit(User $user)
    {
        return view('admin.edit-user', compact('user'));
    }

    
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'regex:/^\+?[0-9]{9,15}$/', Rule::unique('users')->ignore($user->id)],
            
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        $user->save();

        return redirect()->route('admin.dashboard', $user->id)->with('success', 'User updated successfully.');
    }

    public function register(Request $request)
    {
        // Validate registration fields
        $attributes = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => ['required', 'digits:10', 'unique:users'],
            'password' => 'required|string|min:6|confirmed',
            'user_type' => 'in:client,instructor,admin' // Optional
        ]);

        // Create new user with hashed password
        User::create([
            'name' => $attributes['name'],
            'email' => $attributes['email'],
            'phone' => $attributes['phone'],
            'password' => Hash::make($attributes['password']),
            'user_type' => $attributes['user_type'] ?? 'client'
        ]);

        // Redirect to login page with a success message
        return redirect('/login')->with('success', 'Account created successfully! Please login.');
    }
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        // Validate user input
        $attributes = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Attempt to authenticate the user
        if (Auth::attempt($attributes)) {
            // Regenerate session for security
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect user based on their role
            switch ($user->user_type) {
                case 'admin':
                    return redirect('/admin/dashboard');
                case 'instructor':
                    return redirect('/instructor/dashboard');
                case 'client':
                default:
                    return redirect('/client/dashboard');
            }
        }

        // If login fails, return with error
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }

    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration.
     */

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => [
                'nullable',
                Rule::unique('users')->ignore($user->id),
                'regex:/^\+?[0-9]{9,15}$/'
            ],
            'current_password' => 'required|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->phone = $validatedData['phone'] ?? null;

        if (!empty($validatedData['new_password'])) {
            $user->password = Hash::make($validatedData['new_password']);
        }

        $user->save();

        return redirect()->route('setting')->with('success', 'Your settings were updated successfully.');
    }

    public function settingsView()
    {
        $user = Auth::user(); // Get currently authenticated user
        return view('shared.setting', compact('user')); // Return the settings view with user data
    }

    public function createInstructor()
    {
        return view('admin.create-instructor');
    }

    public function storeInstructor(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => ['required', 'digits:10', 'unique:users'],
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $attributes['name'],
            'email' => $attributes['email'],
            'phone' => $attributes['phone'],
            'password' => Hash::make($attributes['password']),
            'user_type' => 'instructor'
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Instructor created successfully');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'User deleted.');
    }

}
