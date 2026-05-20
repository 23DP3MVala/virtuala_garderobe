<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return response()->json([
            'users' => User::select('id', 'name', 'email', 'role', 'created_at')->get()
        ]);
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json([
                'message' => 'Tu nevari izdzēst pats savu kontu'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'message' => 'Lietotājs izdzēsts'
        ]);
    }

    public function makeAdmin(User $user)
    {
        $user->update([
            'role' => 'admin'
        ]);

        return response()->json([
            'message' => 'Lietotājam piešķirta administratora piekļuve',
            'user' => $user
        ]);
    }
}
