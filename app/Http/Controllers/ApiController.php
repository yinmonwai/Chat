<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class ApiController extends Controller
{
    public function login(Request $request)
    {
        // Validate the request data
        $request->validate([
            'email' => 'required|email',


        ]);

        // Attempt to authenticate the user
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // User is authenticated, create a token
            $token = $request->user()->createToken('auth');

            return response()->json(['token' => $token->plainTextToken]);
        } else {
            // Authentication failed, return error response
            return response()->json(['error' => 'Invalid credentials.'], 401);
        }
    }


   public function register( Request $request){


    $validated = $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => ['required', 'confirmed', Password::min(8)],
    ]);

    User::create($validated);
    return response()->json(['msg' => 'User Created'], 200);

   }
}
