<?php


namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SocialAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
       if ($request->has('error') || !$request->has('code')) {
        // User canceled or Google didn't return a code
        return redirect()->route('login');
      }

      try {
        $googleUser = Socialite::driver('google')->stateless()->user();
      } catch (\Exception $e) {
        return redirect('/login')->with('error', 'Github login failed.');
      }

        $fullName = $googleUser->getName();
        $names = explode(' ', $fullName, 2);

        $firstName = $names[0] ?? '';
        $lastName = $names[1] ?? '';

        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user){

            if ($user->status == 'InActive'){
                return redirect()->route('login')->with('error', 'Your account is Suspended');
            }

            $user->first_name = $firstName;
            $user->last_name = $lastName;
            $user->full_name = $googleUser->getName();
            $user->auth_provider = 'google';
            $user->auth_provider_id = $googleUser->getId();
            $user->avatar = $googleUser->getAvatar();
            $user->password = Hash::make('12341234');
            $user->save();
            
        } else {

            $user = User::create([
            'email' => $googleUser->getEmail(),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'full_name' => $googleUser->getName(),
            'auth_provider' => 'github',
            'auth_provider_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
            'password' => Hash::make('12341234'),
            'status' => 'Active',
        ]);

    }


        $user->assignRole('student');

        Auth::login($user);

        return redirect()->route('dashboard');
    }




    public function redirectToGithub()
    {
        return Socialite::driver('github')->redirect();
    }

    public function handleGithubCallback(Request $request)
    {

        if ($request->has('error') || !$request->has('code')) {
        // User canceled or Google didn't return a code
        return redirect()->route('login');
     }

        try {
            $githubUser = Socialite::driver('github')->stateless()->user();
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Github login failed.');
        }


        $fullName = $githubUser->getName();
        $names = explode(' ', $fullName, 2);

        $firstName = $names[0] ?? '';
        $lastName = $names[1] ?? '';

        $user = User::where('email', $githubUser->getEmail())->first();

        if ($user)
        {
            if ($user->status == 'InActive')
            {
                return redirect()->route('login')->with('error', 'Your Account is Suspended');
            } 

            $user->first_name = $firstName;
            $user->last_name = $lastName;
            $user->full_name = $githubUser->getName();
            $user->auth_provider = 'github';
            $user->auth_provider_id = $githubUser->getId();
            $user->avatar = $githubUser->getAvatar();
            $user->password = Hash::make('12341234');
            $user->status = $user->status ?? 'Active'; 
            $user->save();

        } else {

        $user = User::create([
            'email' => $githubUser->getEmail(),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'full_name' => $githubUser->getName(),
            'auth_provider' => 'github',
            'auth_provider_id' => $githubUser->getId(),
            'avatar' => $githubUser->getAvatar(),
            'password' => Hash::make('12341234'),
            'status' => 'Active',
        ]);
    }
       

        $user->assignRole('student');

        Auth::login($user);
        return redirect('/dashboard');
    }

}
