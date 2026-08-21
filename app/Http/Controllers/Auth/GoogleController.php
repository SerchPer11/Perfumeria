<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // Crea usuario si no existe
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'surname' => ' ',
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(uniqid()), // contraseña dummy
                    // agrega campos si tu tabla tiene más
                ]);
            }

            Auth::login($user);

            return redirect()->route('hub'); // o donde desees

        } catch (\Exception $e) {
            return redirect()->route('hub')->with('error', 'Hubo un error al autenticar con Google.');
        }
    }
}
