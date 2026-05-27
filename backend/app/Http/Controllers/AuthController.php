<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated=$request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','string','min:6'],
        ],
        [
            'name.required' => 'Vārds ir obligāts.',
            'email.required' => 'E-pasta adrese ir obligāta.',
            'email.email' => 'Nederīga e-pasta adrese.',
            'email.unique' => 'Šī e-pasta adrese jau ir reģistrēta.',
            'password.required' => 'Parole ir obligāta.',
            'password.min' => 'Parolei jābūt vismaz 6 simbolus garai.',
        ]);
        $user=User::create([
            'name'=>$validated['name'],
            'email'=>$validated['email'],
            'password'=>Hash::make($validated['password']),
            'role' => 'user',
        ]);

        $token=$user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Konts veiksmīgi izveidots',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ], 201);

    }

    public function login(Request $request)
    {
        $validated=$request->validate([
            'email' => ['required','email'],
            'password' => ['required','string'],
        ]);

        if (!Auth::attempt($validated)) {
            throw ValidationException::withMessages([
                'email' => ['Nederīga e-pasta adrese vai parole.'],
            ]);
        }

        $user=Auth::user();
        $token=$user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Pieslēgšanās veiksmīga',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Izrakstīšanās veiksmīga'
        ]);
    }
}
