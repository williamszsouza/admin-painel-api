<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserController extends BaseController
{

    public function login(Request $request){
        Log::debug($request);
     $requestvalidated = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
     ]);


     
     if (Auth::attempt($requestvalidated)){
        $user = Auth::user();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
                'message' => 'Usuário logado com sucesso',
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 200);
     }
     return response()->json([
            'message' => 'Usuário ou senha incorretos'
        ], 401); 


        
    }

    public function getUsers(){
        $allUsers = User::select("*")->count();


        return response()->json(['total' => $allUsers]);

    }
    public function getAllUsers(){
        $allUsers = User::all();


        return response()->json(['user' => $allUsers]);

    }

}

