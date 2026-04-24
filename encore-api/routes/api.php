<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\MyCourseController;
use App\Http\Controllers\Api\VoucherController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\NewsEventController;
use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\MembershipApiController;
use App\Http\Controllers\Api\QuizController;

/*
|--------------------------------------------------------------------------
| Public Routes (No Auth)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/verify-reset-code', [AuthController::class, 'verifyResetCode']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/auth/google', [AuthController::class, 'googleAuth']);
Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
Route::post('/resend-verification-code', [AuthController::class, 'resendVerificationCode']);

// Payment callback (no auth, called by payment gateway)
Route::post('/payments/callback', [PaymentController::class, 'callback']);

// Payment finish redirect (no auth, shown after Midtrans payment)
Route::get('/payments/finish', [PaymentController::class, 'finish']);

/*
|--------------------------------------------------------------------------
| Protected Routes (JWT Auth - Siswa)
|--------------------------------------------------------------------------
*/
// News & Events (public)
Route::get('/news-events', [NewsEventController::class, 'index']);
Route::get('/news-events/{id}', [NewsEventController::class, 'show']);

// Membership Plans (public)
Route::get('/membership-plans', [MembershipApiController::class, 'plans']);

Route::middleware('auth:api')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto']);

    // Courses
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);
    Route::get('/type-courses', [CourseController::class, 'typeCourses']);

    // Materials & Videos
    Route::get('/courses/{courseId}/materials', [MaterialController::class, 'index']);
    Route::get('/materials/{id}', [MaterialController::class, 'show']);
    Route::get('/videos/{id}', [MaterialController::class, 'video']);
    Route::get('/videos/{videoId}/tools', [MaterialController::class, 'videoTools']);
    Route::post('/videos/{id}/watched', [MaterialController::class, 'markWatched']);

    // Quizzes
    Route::get('/quizzes/{quizId}', [QuizController::class, 'show']);
    Route::post('/quizzes/{quizId}/submit', [QuizController::class, 'submit']);
    Route::get('/quizzes/{quizId}/attempts/{attemptId}', [QuizController::class, 'attemptDetail']);

    // Payment
    Route::post('/payments/create', [PaymentController::class, 'create']);
    Route::post('/payments/charge', [PaymentController::class, 'charge']);
    Route::get('/payments/{id}/status', [PaymentController::class, 'status']);
    Route::get('/payments/{id}/pay', [PaymentController::class, 'pay']);

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);
    Route::post('/transactions/{id}/send-receipt', [TransactionController::class, 'sendReceipt']);

    // My Courses
    Route::get('/my-courses', [MyCourseController::class, 'index']);
    Route::get('/my-courses/{id}', [MyCourseController::class, 'show']);

    // Certificates
    Route::get('/certificates', [CertificateController::class, 'index']);
    Route::get('/certificates/{id}', [CertificateController::class, 'show']);
    Route::get('/certificates/{id}/download', [CertificateController::class, 'download']);
    Route::post('/certificates/claim/{courseId}', [CertificateController::class, 'claim']);

    // Voucher
    Route::get('/my-vouchers', [VoucherController::class, 'myVouchers']);
    Route::post('/vouchers/check', [VoucherController::class, 'check']);

    // Reviews
    Route::get('/courses/{courseId}/reviews', [ReviewController::class, 'index']);
    Route::post('/courses/{courseId}/reviews', [ReviewController::class, 'store']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

    // Membership
    Route::post('/memberships/subscribe', [MembershipApiController::class, 'subscribe']);
    Route::get('/my-membership', [MembershipApiController::class, 'myMembership']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/device-tokens', [NotificationController::class, 'registerDevice']);
});
