<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\JobApplicationController;
use App\Http\Controllers\admin\JobsController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

//public routes
Route::get('/', [HomeController::class, 'index'])->name('front.home');
Route::get('/jobs', [JobController::class, 'index'])->name('front.jobs');
Route::get('/jobs/detail/{id}', [JobController::class, 'jobDetail'])->name('front.jobDetail');
Route::post('/apply-job', [JobController::class, 'applyJob'])->name('front.applyJob');
Route::post('/save-job', [JobController::class, 'saveJob'])->name('saveJob');
Route::get('/forgot-password', [AccountController::class, 'forgotPassword'])->name('front.account.forgotPassword');
Route::post('/process-forgot-password', [AccountController::class, 'processForgotPassword'])->name('front.account.processForgotPassword');
Route::get('/reset-password/{token}', [AccountController::class, 'resetPassword'])->name('front.account.resetPassword');
Route::post('/process-reset-password', [AccountController::class, 'processResetPassword'])->name('front.account.processResetPassword');




//private routes
Route::group(['prefix' => 'account', 'middleware' => 'guest'], function(){
   Route::get('/register', [AccountController::class, 'registration'])->name('front.account.registration');
   Route::post('/process-register', [AccountController::class, 'processRegistration'])->name('front.account.processRegistration');
   Route::get('/login', [AccountController::class, 'login'])->name('front.account.login');
   Route::post('/account/authenticate', [AccountController::class, 'authenticate'])->name('front.account.authenticate');
});

Route::group(['prefix' => 'account', 'middleware' => 'auth'], function(){
   Route::get('/profile', [AccountController::class, 'profile'])->name('front.account.profile');
   Route::get('/logout', [AccountController::class, 'logout'])->name('front.account.logout');
   Route::put('/update-profile', [AccountController::class, 'updateProfile'])->name('front.account.updateProfile');
   Route::post('/update-profile-pic', [AccountController::class, 'updateProfilePic'])->name('front.account.updateProfilePic');
   Route::get('/create-job', [AccountController::class, 'createJob'])->name('front.account.job.createJob');
   Route::get('/my-jobs', [AccountController::class, 'myJobs'])->name('front.account.job.myJobs');
   Route::post('/save-job', [AccountController::class, 'saveJob'])->name('front.account.job.saveJob');
   Route::get('/my-jobs/edit/{jobId}', [AccountController::class, 'editJob'])->name('front.account.job.editJob');
   Route::put('/update-job/{jobId}', [AccountController::class, 'updateJob'])->name('front.account.job.updateJob');
   Route::delete('/delete-job', [AccountController::class, 'deleteJob'])->name('front.account.job.deleteJob');
   Route::get('/my-job-applications', [JobController::class, 'myJobApplication'])->name('front.account.job.myJobApplications');
   Route::get('/savedJobs', [AccountController::class, 'savedJobs'])->name('front.account.job.savedJobs');
   Route::delete('/remove-saved-job', [AccountController::class, 'removeSavedJobs'])->name('front.account.job.removeSavedJobs');
   Route::post('/updatePassword', [AccountController::class, 'updatePassword'])->name('front.account.updatePassword');
   });

Route::group(['prefix' => 'job', 'middleware' => 'auth'], function(){
   Route::get('/my-job-application', [JobController::class, 'myJobApplication'])->name('front.account.job.myJobApplication');
   Route::delete('/remove-job-application', [JobController::class, 'removeJobApplication'])->name('front.account.job.removeJobApplication');
   Route::post('/save-job', [JobController::class, 'saveJob'])->name('saveJob');
 });


Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'checkRole']], function(){
 Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
 Route::get('/users', [UserController::class, 'index'])->name('admin.users.list');
 Route::get('/users/edit/{id}', [UserController::class, 'editUser'])->name('admin.users.edit');
 Route::put('/updateUser/{id}', [UserController::class, 'updateUser'])->name('admin.users.updateUser');
 Route::delete('/deleteUser', [UserController::class, 'deleteUser'])->name('admin.users.deleteUser');
 Route::get('/jobs', [JobsController::class, 'index'])->name('admin.jobs.list');
 Route::get('/my-jobs/edit/{jobId}', [JobsController::class, 'editJob'])->name('admin.jobs.editJob');
 Route::put('/update-job/{jobId}', [JobsController::class, 'updateJob'])->name('admin.jobs.updateJob');
 Route::delete('/delete-job', [JobsController::class, 'deleteJob'])->name('admin.jobs.deleteJob');
 Route::get('/jobs-applications', [JobApplicationController::class, 'index'])->name('admin.jobApplications.list');
 Route::delete('/delete-job-application', [JobApplicationController::class, 'deleteJobApplication'])->name('admin.jobApplications.deleteJobApplication');
});

