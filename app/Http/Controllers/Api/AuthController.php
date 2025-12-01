<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Admin;          // ✅ ADDED
use App\Models\Application;    // ✅ already in your file
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            "username" => "required",
            "password" => "required",
            "campus"   => "nullable"  // ✅ CHANGED: allow null for admin
        ]);

        // ✅ 1) TRY ADMIN LOGIN FIRST
        $admin = Admin::where("username", $request->username)
            ->where("password", $request->password) // plain text like your DB
            ->first();

        if ($admin) {
            $token = $admin->createToken("admin-token")->plainTextToken;

            return response()->json([
                "status" => "success",
                "role"   => "admin",
                "token"  => $token,
                "user"   => [
                    "id"        => $admin->id,
                    "username"  => $admin->username,
                    "full_name" => $admin->full_name ?? "Admin",
                ]
            ]);
        }

        // ✅ 2) STUDENT LOGIN (YOUR ORIGINAL CODE)
        $student = Student::where("username", $request->username)
            ->where("password", $request->password)
            ->where("campus", $request->campus)
            ->first();

        if (!$student) {
            return response()->json([
                "status" => "error",
                "message" => "Invalid credentials"
            ], 401);
        }

        $token = $student->createToken("student-token")->plainTextToken;

        return response()->json([
            "status" => "success",
            "role"   => "student",
            "token"  => $token,
            "user"   => [
                "id"        => $student->id,
                "username"  => $student->username,
                "full_name" => $student->full_name,
                "campus"    => $student->campus,
            ]
        ]);
    }

    public function me(Request $request)
    {
        return response()->json(["user" => $request->user()]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(["status" => "success"]);
    }

    // ✅ PROFILE METHOD (YOUR ORIGINAL CODE — NO REMOVALS)
    public function profile(Request $request)
    {
        $student = $request->user();

        if (!$student) {
            return response()->json(["message" => "Unauthorized"], 401);
        }

        $approvedNames = Application::with("scholarship")
            ->where("student_id", $student->id)
            ->whereRaw("LOWER(status) = ?", ["approved"])
            ->orderByDesc("created_at")
            ->get()
            ->map(function ($a) {
                return $a->scholarship?->name;
            })
            ->filter()
            ->values();

        return response()->json([
            "username"           => $student->username,
            "full_name"          => $student->full_name,
            "campus"             => $student->campus,
            "course_year"        => null,
            "active_scholarship" => $approvedNames->isEmpty()
                ? null
                : $approvedNames->join(", "),
        ]);
    }
}
