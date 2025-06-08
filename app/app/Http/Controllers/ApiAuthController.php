<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ApiAuthController extends Controller
{
    public function login(Request $request): Response
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return response(['message' => 'The user has been authenticated successfully'], 200);
        }

        return response(['message' => 'De opgegeven inloggegevens komen niet overeen met onze gegevens.'], 401);
    }

    public function logout(Request $request): Response
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();

        return response(['message' => 'The user has been logged out successfully'], 200);
    }
}
