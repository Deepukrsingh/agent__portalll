<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AgentDirectoryController;
use App\Http\Controllers\JobBoardController;
use App\Http\Controllers\Agent\AgentDashboardController;
use App\Http\Controllers\Company\CompanyDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;

// ─── Public Routes ─────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Public Agent Directory
Route::get('/agents', [AgentDirectoryController::class, 'index'])->name('agents.index');
Route::get('/agents/{user}', [AgentDirectoryController::class, 'show'])->name('agents.show');

// Public Job Board
Route::get('/jobs', [JobBoardController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{jobPosting}', [JobBoardController::class, 'show'])->name('jobs.show');

// ─── Auth Routes (Breeze) ───────────────────────────────────────────────────
require __DIR__.'/auth.php';

// Apply for job (auth required, agent only)
Route::middleware(['auth'])->group(function () {
    Route::post('/jobs/{jobPosting}/apply', [JobBoardController::class, 'apply'])->name('jobs.apply');
});

// ─── Agent Dashboard ────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', [AgentDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AgentDashboardController::class, 'editProfile'])->name('profile');
    Route::post('/profile', [AgentDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/license', [AgentDashboardController::class, 'licenseIndex'])->name('license');
    Route::post('/license', [AgentDashboardController::class, 'licenseStore'])->name('license.store');
    Route::get('/applications', [AgentDashboardController::class, 'myApplications'])->name('applications');
});

// ─── Company Dashboard ───────────────────────────────────────────────────────
Route::middleware(['auth', 'role:company'])->prefix('company')->name('company.')->group(function () {
    Route::get('/dashboard', [CompanyDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [CompanyDashboardController::class, 'editProfile'])->name('profile');
    Route::post('/profile', [CompanyDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/jobs', [CompanyDashboardController::class, 'jobsIndex'])->name('jobs');
    Route::get('/jobs/create', [CompanyDashboardController::class, 'jobsCreate'])->name('jobs.create');
    Route::post('/jobs', [CompanyDashboardController::class, 'jobsStore'])->name('jobs.store');
    Route::get('/jobs/{jobPosting}/edit', [CompanyDashboardController::class, 'jobsEdit'])->name('jobs.edit');
    Route::put('/jobs/{jobPosting}', [CompanyDashboardController::class, 'jobsUpdate'])->name('jobs.update');
    Route::get('/jobs/{jobPosting}/applicants', [CompanyDashboardController::class, 'jobApplicants'])->name('jobs.applicants');
    Route::post('/applicants/{jobApplication}/status', [CompanyDashboardController::class, 'updateApplicantStatus'])->name('applicant.status');
    Route::get('/browse-agents', [CompanyDashboardController::class, 'agentDirectory'])->name('agents');
});

// ─── Admin Dashboard ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/agents', [AdminDashboardController::class, 'agents'])->name('agents');
    Route::post('/agents/{user}/approve', [AdminDashboardController::class, 'approveAgent'])->name('agents.approve');
    Route::get('/companies', [AdminDashboardController::class, 'companies'])->name('companies');
    Route::post('/companies/{user}/approve', [AdminDashboardController::class, 'approveCompany'])->name('companies.approve');
    Route::get('/licenses', [AdminDashboardController::class, 'licenses'])->name('licenses');
    Route::post('/licenses/{licenseApplication}', [AdminDashboardController::class, 'updateLicense'])->name('licenses.update');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'deleteUser'])->name('users.delete');
});
