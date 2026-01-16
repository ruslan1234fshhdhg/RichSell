<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Termwind\Components\Raw;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;

class UserController extends Controller
{
    public function create()
    {
        // Logic to create a new user
        return view('user.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8|confirmed',
            'client_id' => 'required|max:255',
            'api_key' => 'required|max:255',
        ]);
        // Logic to create a new user

       $user=User::create($request->all());
       event(new Registered($user));
        Auth::login($user);

        return redirect()->route('verification.notice');

        // Assuming user creation logic is implemented here
        // Redirect or return a response after user creation

    }
    public function login(){
        // Logic to show login form
        return view('user.login');
    }
    public function logout(){
        // Logic to show login form
        Auth::logout();
        return redirect()->route('login');
    }
    public function loginAuth(Request $request)
    {
        $credentials=$request->validate([
            'email'=>['required','email'],
            'password'=>['required'],
        ]);

        if(Auth::attempt($credentials,$request->boolean('remember'))){
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success','Welcome, ' . Auth::user()->name);
        }

        return back()->withErrors([
            'email'=>'Wrong email or password',
        ]);
        // dd($request->all());
    }

    public function forgotPasswordStore(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['success' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }
    public function resetPasswordUpdate(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
