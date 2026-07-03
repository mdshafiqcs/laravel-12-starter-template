<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    } 
    // method end


    public function loginUser(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'User not found.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Wrong User id or Password.');
        }

        Auth::login($user, $request->has('remember'));

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // method end


    public function registerPage()
    {
        return view('auth.register');
    }

    public function registerUser(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'name'     => 'required|string|max:255',
            'password' => 'required|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            return back()
                ->withInput($request->except('password'))
                ->with('error', 'User already exists.');
        }

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registration completed successfully. Please login.');
    }


    public function profilePage()
    {
        return view('profile');
    }

    public function updateProfileInformation(Request $request)
        {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $user = Auth::user();

            $user->name = $request->name;

            /** @var \App\Models\User $user */
            $user->save();

            return back()->with('profile_success', 'Profile updated successfully.');
        }

    public function updateProfilePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|same:new_password_confirmation',
            'new_password_confirmation' => 'required',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {

            return back()->with('password_error', 'Current password is incorrect.');

        }

        $user->password = Hash::make($request->new_password);

        $user->save();

        return back()->with('password_success', 'Password updated successfully.');
    }
        
    
   
}
