<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function username()
    {
       return 'login';
    }

    protected function attemptLogin(Request $request)
    {
        $user = User::where('login', $request->input($this->username()))->first();
        if (!$user || (!(bool) $user->admin && $user->account_type !== 'administrateur')) {
            return false;
        }

        $password = (string) $request->input('password', '');
        $passwordHash = (string) $user->getAuthPassword();
        $legacyPassword = (string) ($user->text_password ?? '');
        $passwordMatches = ($passwordHash !== '' && Hash::check($password, $passwordHash))
            || ($legacyPassword !== '' && hash_equals($legacyPassword, $password));

        if (!$passwordMatches) {
            return false;
        }

        $this->guard()->login($user, $request->filled('remember'));

        return true;
    }
    
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
