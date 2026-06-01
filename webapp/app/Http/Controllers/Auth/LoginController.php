<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\User;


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
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function authenticated(Request $request, $user) {
        $user->last_login_date = Carbon::now()->toDateTimeString();
        $user->save();
    }
	
	public function resetpassword(){
		return view('auth.passwords.reset');
	}
	
	public function updatepassword(){
		$email = Input::get('email');
		$oldpassword = Input::get('oldpassword');
		$newpassword = Input::get('password');
		$confirmpassword = Input::get('password_confirmation');
		
		if($confirmpassword != $newpassword){
			$password = "Erreur nouveau mot de passe différent de sa confirmation";
			return view('auth.passwords.reset')->withErrors(['password' => $password]);
		}else{
			$user = User::where('users.email', $email)->get();
			//print_r($user);
			if($user->isNotEmpty()){
				
				if(password_verify($oldpassword, $user[0]->password)){
					$password = Hash::make($newpassword);
					User::where('users.email', $email)
						->update(['password' => $password]);
					return redirect()->guest('login')->withErrors(['success' => 'Sauvegarde du nouveau mot de passe éffectué']);
				}else{
					$error = "Mot de passe incorrect";
					return view('auth.passwords.reset')->withErrors(['oldpassword' => $error]);
				}
			}else{
				$error = "Aucun compte lié à cet adresse mail";
				return view('auth.passwords.reset')->withErrors(['email' => $error]);
			}
		}
	}
}
