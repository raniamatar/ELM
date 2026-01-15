<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveRequestAdminController;
use App\Http\Controllers\MessageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard',[LeaveController::class,'dashboard'])->name('dashboard');
    Route::post('/leave-request',[LeaveController::class,'storeLeaveRequest'])->name('leave.store');

    Route::middleware('admin')->prefix('admin')->group(function () {

        //Admin Routs-dashboard-
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::resource('employees', EmployeeController::class);//admin/employee
        Route::resource('leave-types', LeaveTypeController::class);//admin/leaveType
        Route::get('leave-requests', [LeaveRequestAdminController::class, 'index'])//admin/leave requests
            ->name('admin.leave-requests.index');
        Route::get('leave-requests/{id}/approve', [LeaveRequestAdminController::class, 'approve'])
            ->name('leave-requests.approve');
        Route::get('leave-requests/{id}/{user_id}/deny', [LeaveRequestAdminController::class, 'deny'])
            ->name('leave-requests.deny');
        Route::post('leave-requests/{id}/approve', [LeaveRequestAdminController::class, 'storeApproval'])
            ->name('leave-requests.approve.store');
        Route::post('leave-requests/{id}/{user_id}/deny', [LeaveRequestAdminController::class, 'storeDenial'])
            ->name('leave-requests.deny.store');

                // Resourceful route for departments
        Route::resource('departments', DepartmentController::class); // New route added for departments
    });

    //Admin employee-outside website-
    Route::resource('leave-requests', LeaveRequestController::class);// / Leave Request


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/messages/send',[MessageController::class,'send'])->name('messages.send');
    Route::get('/messages',[MessageController::class,'getMessages'])->name('messages');
    Route::put('/messages/{id}/read',[MessageController::class,'markAsRead'])->name('messages.markAsRead');
    Route::put('/messages/{id}/unread',[MessageController::class,'markAsUnread'])->name('messages.markAsUnread');




});

require __DIR__ . '/auth.php';
