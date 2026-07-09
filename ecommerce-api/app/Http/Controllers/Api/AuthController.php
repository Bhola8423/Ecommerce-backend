<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\RegisterRequest;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
       $user = User::create([
        'name' => $request->name ,
        'email' => $request->email ,
        'phone' => $request->phone ,
        'password' => $request->password
       ]);

       return response()->json([
        'message' => "User created successfully !",
        'user' => $user
       ]);
    }
}   
