<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

use Illuminate\Support\Facades\Auth;
use App\Models\User;

class GoogleAuthController extends Controller
{
    public function redirect(){
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle(){
        try {
            $google_user = Socialite::driver('google')->user();
            $user = User::where('social_id', $google_user->getId())->first();
            // dd($google_user->getID(),$user);
            if (!$user) {
                $new_user = User::UpdateOrCreate([
                    'name' => $google_user->getName(),
                    'email' => $google_user->getEmail(),
                    'password' => encrypt('123'),
                    'social_id' => $google_user->getID(),
                ]);

                Auth::login($new_user);

                return redirect()->intended('dashboard');
            } else {
                Auth::login($user);

                return redirect()->intended('dashboard');
            }
        } catch (\Throwable $th) {
            dd("Something is wrong: " . $th->getMessage());
        }
    }

}
