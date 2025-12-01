<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Student; // ✅ IMPORTANT: students table
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * STUDENT: list notifications
     * returns broadcast + personal notifications
     */
    public function index(Request $request)
    {
        $student = $request->user(); // logged in student (Sanctum)

        $notifs = Notification::whereNull('student_id') // broadcast
            ->orWhere('student_id', $student->id)       // personal
            ->orderByDesc('id')
            ->get();

        return response()->json($notifs);
    }

    /**
     * STUDENT: unread count badge
     */
   public function unreadCount(Request $request)
{
    $student = $request->user();

    $count = Notification::where(function ($q) use ($student) {
            $q->whereNull('student_id')
              ->orWhere('student_id', $student->id);
        })
        ->whereNull('read_at')
        ->count();

    return response()->json(['count' => $count]);
}
    /**
     * STUDENT: mark one as read
     */
    public function markRead($id, Request $request)
    {
        $student = $request->user();

        $notif = Notification::where('id', $id)
            ->where(function ($q) use ($student) {
                $q->whereNull('student_id')
                  ->orWhere('student_id', $student->id);
            })
            ->firstOrFail();

        $notif->update(['read_at' => now()]);

        return response()->json(['status' => 'success']);
    }

    /**
     * CREATE NOTIFICATION (for testing or admin)
     * - if username is NOT provided => broadcast to all (student_id = null)
     * - if username provided => personal to that student
     * NOTE: works even if you don't have admin auth
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string',
            'body'     => 'required|string',
            'type'     => 'required|string',  // info | warning | action
            'username' => 'nullable|string',  // optional for broadcast
        ]);

        $studentId = null;

        // ✅ If username provided, find student in students table
        if ($request->filled('username')) {
            $student = Student::where('username', $request->username)->first();

            if (!$student) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Student username not found'
                ], 404);
            }

            $studentId = $student->id;
        }

        $notif = Notification::create([
            'student_id' => $studentId,               // null=broadcast
            'title'      => $request->title,
            'body'       => $request->body,
            'type'       => $request->type,
            'created_by' => auth()->id() ?? 0,        // ✅ fallback so Postman works
        ]);

        return response()->json([
            'status' => 'success',
            'notification' => $notif
        ]);
    }
}
