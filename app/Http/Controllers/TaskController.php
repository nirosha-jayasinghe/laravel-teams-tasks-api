<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if($user->isAdmin()){
            $tasks = Task::with(['assignedTo','creator'])->paginate(20);
        } elseif($user->isManager()){
            $tasks = Task::whereHas('assignedTo', function($q) use ($user){
                $q->where('team_id', $user->team_id);
            })->with(['assignedTo','creator'])->paginate(20);
        } else {
            $tasks = Task::where('assigned_to', $user->id)->with('creator')->paginate(20);
        }
        return response()->json($tasks);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', Task::class);
        $data = $request->validate([
            'title'=>'required|string',
            'description'=>'nullable|string',
            'due_date'=>'nullable|date',
            'assigned_to'=>'required|exists:users,id',
        ]);

        // if manager, ensure assigned user is in same team
        $user = $request->user();
        $assigned = User::findOrFail($data['assigned_to']);
        if($user->isManager() && $assigned->team_id !== $user->team_id){
            return response()->json(['message'=>'Cannot assign to user outside your team'], 403);
        }

        $task = Task::create(array_merge($data, ['created_by'=>$user->id]));
        // notify assigned user (queued)
        $assigned->notify(new \App\Notifications\TaskAssignedNotification($task));
        return response()->json($task, 201);
    }

    public function update(Request $req, Task $task): JsonResponse
    {
        Gate::authorize('update', $task);
        $data = $req->validate([
            'title'=>'sometimes|required|string',
            'description'=>'sometimes|nullable|string',
            'due_date'=>'sometimes|nullable|date',
            'assigned_to'=>'sometimes|exists:users,id',
            'status'=>'sometimes|in:pending,in_progress,done'
        ]);

        if(isset($data['assigned_to'])){
            $assigned = User::findOrFail($data['assigned_to']);
            if($req->user()->isManager() && $assigned->team_id !== $req->user()->team_id){
                return response()->json(['message'=>'Cannot assign to user outside your team'], 403);
            }
        }

        $task->update($data);

        // if assigned changed, notify new assignee
        if(isset($data['assigned_to'])){
            $task->assignedTo->notify(new \App\Notifications\TaskAssignedNotification($task));
        }

        return response()->json($task);
    }

    public function updateStatus(Request $req, Task $task): JsonResponse
    {
        Gate::authorize('updateStatus', $task);
        $data = $req->validate(['status'=>'required|in:pending,in_progress,done']);
        $task->status = $data['status'];
        $task->save();
        return response()->json($task);
    }

    public function destroy(Request $req, Task $task): JsonResponse
    {
        Gate::authorize('delete', $task);
        $task->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
