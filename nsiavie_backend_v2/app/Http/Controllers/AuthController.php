<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\userResource;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Mail\ResetPassword;
use App\Mail\ResendMail;

class AuthController extends Controller
{
    public function createUser(Request $request)
    {
        try {
            //Validated
            $data = $request->all();
            $validateUser = Validator::make($data,
            [
                'email' => 'required|email|unique:users,email',
                'name' => 'required|string',
                'password' => 'required|string|min:6|confirmed',
            ]);

            $user_group = 1;
            $role_level = 2;
            $postname = "NSIA";
            $activity_flag = 1;
            $last_login_date = now();

            if($validateUser->fails()){
                return response()->json([
                    'status' => false,
                    'message' => 'validation error',
                    'errors' => $validateUser->errors()
                ], 401);
            }

            $data['password'] = Hash::make($data['password']);
            $data['last_login_date'] = $last_login_date;
            $data['activity_flag'] = $activity_flag;
            $data['postname'] = $postname;
            $data['role_level'] = $role_level;
            $data['user_group'] = $user_group;

            $user = User::create($data);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response(['message' => 'utilisateur créé avec succès.','status' => true]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Login The User
     * @param Request $request
     * @return User
     */
    public function loginUser(Request $request)
    {
        try {
            $validateUser = Validator::make($request->all(),
            [
                'email' => 'required|email',
                'password' => 'required'
            ]);

            if($validateUser->fails()){
                return response()->json([
                    'status' => false,
                    'message' => 'validation error',
                    'errors' => $validateUser->errors()
                ], 401);
            }

            if(!Auth::attempt($request->only(['email', 'password']))){
                return response()->json([
                    'status' => false,
                    'message' => 'Email & Password does not match with our record.',
                ], 401);
            }

            $user = User::where('email', $request->email)->first();

            $token = auth()->user()->createToken('auth_token')->plainTextToken;

            return response(['user' => auth()->user(), 'access_token' => $token,'token_type' => 'Bearer','status' => true]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function me(Request $request)
    {
        $result = auth()->user();
        return response()->json([
            'data' => $result,
            'status' => true,
        ]);
    }

    function changePassword(Request $request) {

        $data = $request->all();
        $validator = Validator::make($data, [
            'email' => 'required|string|email|',
            'newPassword' => 'required|string|min:6',
            'confirm_password_new' => 'required|same:newPassword',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors(), 'Validation Error']);
        };

        if(isset($data['newPassword']) && !empty($data['newPassword']) && $data['newPassword'] !== "" && $data['newPassword'] !=='undefined') {
            auth()->user()->password = Hash::make($data['newPassword']);
            $token = auth()->user()->createToken('auth_token')->plainTextToken;

            auth()->user()->save();

            return response()->json(['user' => auth()->user(),'access_token' => $token,'status' => true,'message' => "Mot de passe modifié avec succès"]);
        }
        else {
            return response()->json(['message' => 'informations incorrecte','status' => false]);
        }
        return response()->json(['message' => 'informations incorrecte','status' => false]);
    }



    public function resendCode(Request $request)
    {

        $check_addr = User::where('email',$request['email'])->first();


        if(is_null($check_addr)){

            return response()->json([
                'message' => "Votre adresse email n'existe pas",
                'status' => false
            ]);
        }

        $link = mt_rand(1000, 9999);


        $check_addr->update(['code' => $link]);


        if (Mail::to($check_addr->email)->send(new resendMail($check_addr->code))) {
            return response()->json([
                'message' => 'Vous avez reçu un nouveau code',
                'status' => true
            ]);
        }else {
            return response()->json([
                'message' => "Nous n'avons pas pu vous envoyer un nouveau code",
                'status' => false
            ]);
        }



    }



    public function resetPassword(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                    'message' => "l'adresse e-mail est incorrecte",
                    'status' => false
            ]);
        }

        $token = mt_rand(1000, 9999);

        $user['code'] = $token;
        $user->save();

        if(Mail::to($request->email)->send(new ResetPassword($user->code))) {
            return response()->json([
                    'message' => "Nous vous avons envoyer un code pour changer votre mot de passe",
                    'status' => true
            ]);
        }else {
            return response()->json([
                'message' => "Nous n'avons pas pu vous envoyer l'email.",
                'status' => false
             ]);
        }

    }


    public function forgotPasswordValidate(Request $request)
    {
        $check_addr = User::where('email',$request['email'])->first();

        if(is_null($check_addr)){

            return response()->json([
                'message' => "Votre adresse email n'existe pas",
                'status' => false
            ]);
        }

        if ($check_addr->code == $request['code']) {

            return response()->json([
                    'message' => "Code correct , veuillez changer le mot de passe",
                    'status' => true
            ]);
        }
        return response()->json([
                    'message' => "Le code a échoué",
                    'status' => false
            ]);
    }


    function newPassword(Request $request) {

        $data = $request->all();
        $validator = Validator::make($data, [
            'email' => 'required|string|email|',
            'newPassword' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors(), 'Validation Error']);
        };


        $user = User::where('email',$data['email'])->first();

        if(is_null($user)){

            return response()->json([
                'message' => "Votre adresse email n'existe pas",
                'status' => false
            ]);
        }

        if($user && isset($data['newPassword']) && !empty($data['newPassword']) && $data['newPassword'] !== "" && $data['newPassword'] !=='undefined') {
            $user['password'] = Hash::make($data['newPassword']);
            $user['code'] = '';
            $token = $user->createToken('auth_token')->plainTextToken;

            $user->save();

            return response()->json(['user' => $user, 'access_token' => $token]);
        }
        else {
            return response()->json(['message' => 'informations incorrecte','status' => false]);
        }
    }

    public function logout()
    {
        auth()->user()->tokens()->delete();

        return response()->json([
            'message' => 'Tokens Revoked'
        ]);
    }
}
