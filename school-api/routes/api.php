<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\StudentController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\EnrollmentController;
use App\Http\Controllers\Api\V1\Finance\FeeController;
use App\Http\Controllers\Api\V1\Finance\InvoiceController;
use App\Http\Controllers\Api\V1\Finance\PaymentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Versioned API routes grouped under /api/v1
*/

Route::prefix('v1')->name('api.v1.')->group(function (): void {
	// Authentication
	Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
	Route::post('auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum')->name('auth.logout');

	// Students
	Route::middleware(['auth:sanctum'])->group(function (): void {
		Route::apiResource('students', StudentController::class);
		Route::get('students/{student}/enrollments', [StudentController::class, 'enrollments'])->name('students.enrollments');
		Route::get('students/{student}/transcript', [StudentController::class, 'transcript'])->name('students.transcript');

		        // Courses
        Route::apiResource('courses', CourseController::class);
        Route::get('courses/{course}/enrollments', [CourseController::class, 'enrollments'])->name('courses.enrollments');

        // Departments, Programs, Terms, Offerings, Instructors
        Route::apiResource('departments', \App\Http\Controllers\Api\V1\DepartmentController::class);
        Route::apiResource('programs', \App\Http\Controllers\Api\V1\ProgramController::class);
        Route::apiResource('terms', \App\Http\Controllers\Api\V1\TermController::class);
        Route::apiResource('offerings', \App\Http\Controllers\Api\V1\CourseOfferingController::class);
        Route::apiResource('instructors', \App\Http\Controllers\Api\V1\InstructorController::class);

		// Enrollments
		Route::apiResource('enrollments', EnrollmentController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
		Route::post('enrollments/{enrollment}/grade', [EnrollmentController::class, 'grade'])->name('enrollments.grade');
		Route::post('enrollments/{enrollment}/attendance', [EnrollmentController::class, 'markAttendance'])->name('enrollments.attendance');

		// Finance
		Route::apiResource('fees', FeeController::class);
		Route::apiResource('invoices', InvoiceController::class);
		Route::post('invoices/{invoice}/issue', [InvoiceController::class, 'issue'])->name('invoices.issue');
		Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
		Route::post('payments/{payment}/confirm', [PaymentController::class, 'confirm'])->name('payments.confirm');
	});
});