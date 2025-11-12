<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function show()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $remember = $request->has('remember'); //check if checkbox is ticked
            Auth::login($user, $remember); //pass the remember token to the login method

            return redirect('/home')->with('success', 'Logged in successfully!');
        } else {
            return back()->withErrors(['login' => 'Invalid email or password. Please try again.']);
        }
    }
}
