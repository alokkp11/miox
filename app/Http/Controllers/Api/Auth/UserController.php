<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
   public function sanctumAuth(Request $request)
   {
        try {
            $request->validate([
                'email' => 'required|email'
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || !$request->has('email')) {
                throw ValidationException::withMessages([
                    'email' => ['The provided credentials are incorrect.'],
                ]);
            }
            $token = $user->createToken($request->email)->plainTextToken;
            return response()->json(['status' => 'success', 'access_token' => $token], 202);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
   }
}
