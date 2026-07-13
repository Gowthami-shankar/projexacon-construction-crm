<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteUpdateController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\AgreementController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteManagerController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\Client\ProfileController as ClientProfileController;
use App\Http\Controllers\Client\ModificationRequestController as ClientModificationRequestController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ChangeRequestController;
use App\Http\Controllers\AccountantController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EmployeeAssignmentController;
use App\Http\Controllers\Client\ModificationRequestController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::redirect('/client_portal', '/client/portal');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::get('/signup', [AuthController::class, 'showSignupForm'])->name('signup');
Route::post('/signup', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/progress-photos/{photo}', [SiteManagerController::class, 'showProgressPhoto'])->name('progress_photos.show');
    Route::get('/handover/{handover}/signature', [HandoverController::class, 'signature'])->name('handover.signature');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/settings/preferences', [ProfileController::class, 'updatePreferences'])->name('profile.preferences');
    Route::get('/profile/photo/{user}', [ProfileController::class, 'photo'])->name('profile.photo');

    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    // Role Dashboards
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('dashboards.admin');
    });

    Route::middleware(['role:Project Manager'])->group(function () {
        Route::get('/project-manager/dashboard', [DashboardController::class, 'projectManager'])->name('dashboards.project_manager');
    });

    Route::middleware(['role:Site Manager'])->group(function () {
        Route::get('/site-manager/dashboard', [DashboardController::class, 'siteManager'])->name('dashboards.site_manager');
    });

    Route::middleware(['role:Accountant'])->group(function () {
        Route::get('/accountant/dashboard', [AccountantController::class, 'index'])->name('dashboards.accountant');
    });

    Route::middleware(['role:Employee'])->group(function () {
        Route::get('/employee/dashboard', [DashboardController::class, 'employee'])->name('dashboards.employee');
    });

    // Admin Only
    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('clients', ClientController::class);
        Route::resource('users', UserManagementController::class)->except(['show']);

        // Notification Settings & Email Logs
        Route::get('/admin/settings/notifications', [App\Http\Controllers\NotificationSettingsController::class, 'index'])->name('admin.settings.notifications');
        Route::post('/admin/settings/notifications', [App\Http\Controllers\NotificationSettingsController::class, 'update'])->name('admin.settings.notifications.update');

        Route::get('/admin/email-logs', [App\Http\Controllers\EmailLogController::class, 'index'])->name('admin.email_logs.index');
        Route::get('/admin/email-logs/{emailLog}/retry', [App\Http\Controllers\EmailLogController::class, 'retry'])->name('admin.email_logs.retry');
    });

    // Project Oversight (Admin, Project Manager, Site Manager, Employee)
    Route::middleware(['role:Admin,Project Manager,Site Manager,Employee'])->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::resource('meetings', MeetingController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    // Site Updates and Issues Module (Admin, Project Manager, Site Manager, Employee)
    Route::middleware(['role:Admin,Project Manager,Site Manager,Employee'])->group(function () {
        Route::get('/site-updates/daily', [SiteManagerController::class, 'daily'])->name('site_updates.daily');
        Route::post('/site-updates/daily', [SiteManagerController::class, 'storeDaily'])->name('site_updates.daily.store');
        Route::put('/site-updates/daily/{siteUpdate}', [SiteManagerController::class, 'updateDaily'])->name('site_updates.daily.update');
        Route::delete('/site-updates/daily/{siteUpdate}', [SiteManagerController::class, 'destroyDaily'])->name('site_updates.daily.destroy');
        Route::post('/site-updates/daily/{siteUpdate}/approve', [SiteManagerController::class, 'approveDaily'])->name('site_updates.daily.approve');
        Route::post('/site-updates/daily/{siteUpdate}/reject', [SiteManagerController::class, 'rejectDaily'])->name('site_updates.daily.reject');

        Route::get('/site-updates/issues', [SiteManagerController::class, 'issues'])->name('site_updates.issues');
        Route::post('/site-updates/issues', [SiteManagerController::class, 'storeIssue'])->name('site_updates.issues.store');
        Route::put('/site-updates/issues/{issue}', [SiteManagerController::class, 'updateIssue'])->name('site_updates.issues.update');
        Route::delete('/site-updates/issues/{issue}', [SiteManagerController::class, 'destroyIssue'])->name('site_updates.issues.destroy');
    });

    // Material and Progress Module (Admin, Site Manager)
    Route::middleware(['role:Admin,Site Manager'])->group(function () {
        Route::get('/site-updates/material', [SiteManagerController::class, 'material'])->name('site_updates.material');
        Route::post('/site-updates/material', [SiteManagerController::class, 'storeMaterial'])->name('site_updates.material.store');
        Route::put('/site-updates/material/{materialUsage}', [SiteManagerController::class, 'updateMaterial'])->name('site_updates.material.update');
        Route::delete('/site-updates/material/{materialUsage}', [SiteManagerController::class, 'destroyMaterial'])->name('site_updates.material.destroy');

        Route::get('/site-updates/progress', [SiteManagerController::class, 'progress'])->name('site_updates.progress');
        Route::post('/site-updates/progress', [SiteManagerController::class, 'storeProgress'])->name('site_updates.progress.store');
        Route::put('/site-updates/progress/{progress}', [SiteManagerController::class, 'updateProgress'])->name('site_updates.progress.update');
        Route::delete('/site-updates/progress/{progress}', [SiteManagerController::class, 'destroyProgress'])->name('site_updates.progress.destroy');
    });

    // Employee Assignments Module (Admin, Project Manager)
    Route::middleware(['role:Admin,Project Manager'])->group(function () {
        Route::resource('assignments', EmployeeAssignmentController::class)->except(['create', 'show', 'edit']);
    });

    // Change Requests (Admin, Project Manager, Site Manager, Employee)
    Route::middleware(['role:Admin,Project Manager,Site Manager,Employee'])->group(function () {
        Route::post('/change_requests/{changeRequest}/approve', [ChangeRequestController::class, 'approve'])->name('change_requests.approve');
        Route::post('/change_requests/{changeRequest}/reject', [ChangeRequestController::class, 'reject'])->name('change_requests.reject');
        Route::post('/change_requests/{changeRequest}/complete', [ChangeRequestController::class, 'complete'])->name('change_requests.complete');
            Route::get('/change_requests/{changeRequest}/download-attachment', [ChangeRequestController::class, 'downloadAttachment'])->name('change_requests.download_attachment');
        Route::resource('change_requests', ChangeRequestController::class)
            ->parameters(['change_requests' => 'changeRequest']);
    });

    // Financial (Admin, Project Manager, Accountant)
    Route::middleware(['role:Admin,Project Manager,Accountant'])->group(function () {
        Route::get('/billing/{invoice}/print', [InvoiceController::class, 'print'])->name('billing.print');
        Route::resource('billing', InvoiceController::class)
            ->except(['create', 'edit'])
            ->parameters(['billing' => 'invoice']);
        Route::resource('payments', PaymentController::class)->only(['store', 'destroy']);
    });

    // Accountant Module (Admin, Accountant)
    Route::middleware(['role:Admin,Accountant'])->group(function () {
        Route::get('/accountant', [AccountantController::class, 'index'])->name('accountant');
        Route::post('/accountant/costs', [AccountantController::class, 'storeCost'])->name('accountant.costs.store');
        Route::delete('/accountant/costs/{projectCost}', [AccountantController::class, 'destroyCost'])->name('accountant.costs.destroy');
    });

    // Reports & Exports
    Route::middleware(['role:Admin,Project Manager,Site Manager,Accountant,Employee'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
        Route::get('/reports/export/{format}', [ReportController::class, 'export'])->name('reports.export');
    });

    // Legal & Closing (Admin, Project Manager, Site Manager)
    Route::middleware(['role:Admin,Project Manager,Site Manager'])->group(function () {
        Route::get('/agreements/{agreement}/download', [AgreementController::class, 'download'])->name('agreements.download');
        Route::get('/agreements/{agreement}/print', [AgreementController::class, 'print'])->name('agreements.print');
        Route::resource('agreements', AgreementController::class)->except(['create', 'edit', 'update']);
        Route::resource('handover', HandoverController::class)->except(['create', 'show', 'edit']);
    });

    // Client Portal - Landing page and modules for Clients
    Route::middleware(['role:Admin,Client'])->prefix('client')->name('client.')->group(function () {
        Route::get('/portal', [ClientDashboardController::class, 'index'])->name('portal');
        
        // Client specific modules
        Route::get('/projects', [App\Http\Controllers\Client\ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}', [App\Http\Controllers\Client\ProjectController::class, 'show'])->name('projects.show');
        Route::get('/projects/{project}/documents/{document}/download', [App\Http\Controllers\Client\ProjectController::class, 'downloadDocument'])->name('projects.documents.download');
        
        Route::get('/meetings', [App\Http\Controllers\Client\MeetingController::class, 'index'])->name('meetings.index');
        Route::post('/meetings', [App\Http\Controllers\Client\MeetingController::class, 'store'])->name('meetings.store');
        
        Route::get('/agreements', [App\Http\Controllers\Client\AgreementController::class, 'index'])->name('agreements.index');
        Route::get('/agreements/{agreement}', [App\Http\Controllers\Client\AgreementController::class, 'show'])->name('agreements.show');
        Route::get('/agreements/{agreement}/download', [App\Http\Controllers\Client\AgreementController::class, 'download'])->name('agreements.download');
        Route::get('/agreements/{agreement}/print', [App\Http\Controllers\Client\AgreementController::class, 'print'])->name('agreements.print');
        
        Route::get('/billing', [App\Http\Controllers\Client\InvoiceController::class, 'index'])->name('billing.index');
        Route::get('/invoices/{invoice}/download', [App\Http\Controllers\Client\InvoiceController::class, 'download'])->name('invoices.download');
        Route::get('/invoices/{invoice}/print', [App\Http\Controllers\Client\InvoiceController::class, 'print'])->name('invoices.print');
        
        Route::get('/handover', [App\Http\Controllers\Client\HandoverController::class, 'index'])->name('handover.index');
        Route::get('/handover/{handover}/download', [App\Http\Controllers\Client\HandoverController::class, 'download'])->name('handover.download');
        Route::post('/handover/{handover}/approve', [App\Http\Controllers\Client\HandoverController::class, 'approve'])->name('handover.approve');
        Route::get('/handover/{handover}/acknowledgement', [App\Http\Controllers\Client\HandoverController::class, 'acknowledgement'])->name('handover.acknowledgement');
            Route::post('/projects/{project}/request-modification', [ClientModificationRequestController::class, 'store'])->name('projects.request_modification.store');
            Route::get('/projects/{project}/requests/{changeRequest}/attachment', [ClientModificationRequestController::class, 'downloadAttachment'])->name('projects.requests.attachment.download');
        Route::get('/profile', [ClientProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ClientProfileController::class, 'update'])->name('profile.update');
        Route::get('/settings', [ClientProfileController::class, 'settings'])->name('settings');
        Route::post('/settings/password', [ClientProfileController::class, 'updatePassword'])->name('settings.password');
        Route::post('/settings/preferences', [ClientProfileController::class, 'updatePreferences'])->name('settings.preferences');
    });
});
