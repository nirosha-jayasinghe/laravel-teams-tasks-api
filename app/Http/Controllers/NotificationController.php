<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        return response()->json([
            'unread' => $user->unreadNotifications,
            'all' => $user->notifications()->paginate(20),
        ]);
    }

    public function markAsRead(Request $request, $id = null): JsonResponse
    {
        $user = $request->user();
        if($id){
            $user->notifications()->where('id', $id)->first()?->markAsRead();
        } else {
            $user->unreadNotifications->markAsRead();
        }
        return response()->json(['message'=>'Marked as read']);
    }
}
