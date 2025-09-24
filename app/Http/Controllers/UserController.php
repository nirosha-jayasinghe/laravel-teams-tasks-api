<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function store(Request $req): JsonResponse
    {
        Gate::authorize('create', User::class); // or role:admin
        $data = $req->validate([
            'name'=>'required|string','email'=>'required|email|unique:users,email','password'=>'required|min:6|confirmed',
            'role'=>'required|in:admin,manager,user',
            'team_id'=>'nullable|exists:teams,id'
        ]);
        $user = User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>bcrypt($data['password']),
            'role'=>$data['role'],
            'team_id'=>$data['team_id'] ?? null
        ]);
        return response()->json($user, 201);
    }
}
