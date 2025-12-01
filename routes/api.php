<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardStatsController;
use App\Http\Controllers\Api\ScholarshipController;
use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\AdminApplicationController;


// ---------- PUBLIC ----------
Route::post("/login", [AuthController::class, "login"]);

// ---------- PROTECTED ----------
Route::middleware("auth:sanctum")->group(function () {

    // auth
    Route::post("/logout", [AuthController::class, "logout"]);
    Route::get("/me", [AuthController::class, "me"]);

    // ✅ PROFILE ROUTE (ADDED)
    Route::get("/profile", [AuthController::class, "profile"]);

    // dashboard
    Route::get("/dashboard/stats", [DashboardStatsController::class, "totals"]);
    Route::get("/dashboard/applicants-per-scholarship", [DashboardStatsController::class, "applicantsPerScholarship"]);
    Route::get("/dashboard/status-distribution", [DashboardStatsController::class, "statusDistribution"]);

    // scholarships + applications
    Route::get("/scholarships", [ScholarshipController::class, "index"]);
    Route::post("/apply", [ApplicationController::class, "apply"]);
    Route::get("/my-applications", [ApplicationController::class, "myApplications"]);
    Route::delete("/remove-application/{id}", [ApplicationController::class, "remove"]);

    // notifications (students)
    Route::get("/notifications", [NotificationController::class, "index"]);
    Route::get("/notifications/unread-count", [NotificationController::class, "unreadCount"]);
    Route::post("/notifications/{id}/read", [NotificationController::class, "markRead"]);

    // notifications (admin create)
    Route::post("/notifications", [NotificationController::class, "store"]);

        // ✅ ADMIN applications
    Route::get("/admin/applications", [AdminApplicationController::class, "index"]);
    Route::post("/admin/applications/{id}/approve", [AdminApplicationController::class, "approve"]);
    Route::post("/admin/applications/{id}/reject", [AdminApplicationController::class, "reject"]);

});
