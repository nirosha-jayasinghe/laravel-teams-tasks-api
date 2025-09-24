<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TeamController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', Team::class); // or use role middleware
        $data = $request->validate(['name'=>'required|string','description'=>'nullable|string']);
        $team = Team::create($data);
        return response()->json($team, 201);
    }

    public function assignUser(Request $request): JsonResponse
    {
        $request->validate(['team_id'=>'required|exists:teams,id','user_id'=>'required|exists:users,id']);
        $user = User::findOrFail($request->user_id);
        $team = Team::findOrFail($request->team_id);
        $user->team_id = $team->id;
        $user->save();
        return response()->json(['message'=>'User assigned to team','user'=>$user]);
    }
}
