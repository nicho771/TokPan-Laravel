<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Exception;   

class LoginController extends Controller
{

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }
    public function redirectToProvider()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleProviderCallback()
    {
        try {

            $googleUser = Socialite::driver('google')->stateless()->user();
            // dd($googleUser);

            $finduser = User::where('email', $googleUser->email)->first();

            if ($finduser) {

                $finduser->update([
                    'gauth_id' => $googleUser->id,
                    'gauth_type' => 'google',
                    'email_verified_at' => now(),
                ]);

                Auth::login($finduser);

                return redirect('/dashboard');
            } else {

                $newUser = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'gauth_id' => $googleUser->id,
                    'gauth_type' => 'google',
                    'password' => Hash::make('admin123'),
                ]);

                Auth::login($newUser);

                return redirect('member/dashboard');
            }
        } catch (\Exception $e) {
            dd($e);
        }
    }
}
