<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     * Shows the registration signup form to new prospective users.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     * Saves new user account submissions to your database file structure.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validates credentials, ensuring that names exist and email structures remain wholly unique inside the database
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Generates a row database mapping record containing name, email, and safely encrypted password strings
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Fires a default system event indicating registration is complete (can trigger greeting emails automatically)
        event(new Registered($user));

        // Magically signs the user session in automatically right after account production completes
        Auth::login($user);

        // Dispatches the newly made user directly down into the Home dashboard main panel route
        return redirect(RouteServiceProvider::HOME);
    }
}