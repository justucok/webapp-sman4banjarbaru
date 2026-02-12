<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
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
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nisn' => ['required', 'string', 'numeric'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        if (str_ends_with($request->email, '@sman4banjarbaru.com')) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['email' => 'You cannot use an @sman4banjarbaru.com email address for registration.']);
        }

        // $user = User::create([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'password' => Hash::make($request->password),
        // ]);

        // Check on alumni table for NISN and not registered
        $alumni = Alumni::where('nisn', $request->nisn)
            ->where('is_registered', false)
            ->firstOrFail();

        // Update alumni email with registration email
        $alumni->email = $request->email;
        $alumni->is_registered = true;
        $alumni->save();

        // Create new user referencing the alumni
        $user = User::create([
            'alumni_id' => $alumni->id,
            'name' => $alumni->name,
            'email' => $alumni->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // if ($user) {
        //     Log::info("User registered successfully.", [
        //         'user_id' => $user->id,
        //         'alumni_id' => $alumni->id,
        //         'email' => $user->email
        //     ]);
        // } else {
        //     Log::error("Failed to register user for alumni.", [
        //         'alumni_id' => $alumni->id,
        //         'email' => $request->email
        //     ]);
        // }

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
