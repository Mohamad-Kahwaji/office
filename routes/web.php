<?php

use App\Http\Controllers\Admin_managementController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DirectorateController;
use App\Http\Controllers\MonthlyReportController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\ProgramDocumentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QualificationController;
use App\Http\Controllers\ReportItemController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SkillsController;
use App\Http\Controllers\SpecializationController;
use App\Http\Controllers\StatususerController;
use App\Http\Controllers\TalentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\User_managementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| المسارات العامة (Public & Authentication)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// استعادة كلمة المرور عبر رمز التحقق (OTP)
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])
    ->middleware('throttle:5,1')
    ->name('password.sendOtp');

Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])
    ->middleware('throttle:10,1')
    ->name('password.update');

Route::get('/account/pending', function () {
    $user = auth('user')->user();

    if (! $user) {
        return redirect()->route('login');
    }

    if ($user->status === 'accept') {
        return redirect()->route('index');
    }

    return view('page_pending', compact('user'));
})->name('account.pending');

/*
|--------------------------------------------------------------------------
| المسارات المشتركة للمسجّلين (SuperAdmin, Admin, User) + فحص الصلاحيات
|--------------------------------------------------------------------------
*/
Route::middleware('auth:superAdmin,admin,user')->group(function () {
    // تسجيل الخروج ولوحة التحكم (متاحة لكل مسجّل دخول)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/index', [DashboardController::class, 'index'])->name('index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // الملف الشخصي (متاح لكل مسجّل دخول)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [PersonalController::class, 'edit'])->name('edit');
        Route::put('/', [PersonalController::class, 'update'])->name('update');
    });

    // بنك الكفاءات
    Route::prefix('talent')->name('talent.')->group(function () {
        Route::get('/', [TalentController::class, 'index'])->middleware('can:talent.view')->name('index');
        Route::get('/create', [TalentController::class, 'create'])->middleware('can:talent.create')->name('create');
        Route::post('/', [TalentController::class, 'store'])->middleware('can:talent.create')->name('store');
        Route::get('/{talent}/edit', [TalentController::class, 'edit'])->middleware('can:talent.edit')->name('edit');
        Route::put('/{talent}', [TalentController::class, 'update'])->middleware('can:talent.edit')->name('update');
        Route::patch('/{talent}/status', [TalentController::class, 'updateStatus'])->middleware('can:talent.status')->name('updateStatus');
    });

    // المرفقات (الاستوديو الإعلامي)
    Route::prefix('attachments')->name('attachments.')->group(function () {
        Route::get('/', [AttachmentController::class, 'index'])->middleware('can:attachments.view')->name('index');
        Route::post('/', [AttachmentController::class, 'store'])->middleware('can:attachments.create')->name('store');
        Route::put('/{attachment}', [AttachmentController::class, 'update'])->middleware('can:attachments.edit')->name('update');
        Route::delete('/{attachment}', [AttachmentController::class, 'destroy'])->middleware('can:attachments.delete')->name('destroy');
    });

    // بنك المشاريع
    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->middleware('can:projects.view')->name('index');
        Route::post('/', [ProjectController::class, 'store'])->middleware('can:projects.create')->name('store');
        Route::put('/{project}', [ProjectController::class, 'update'])->middleware('can:projects.edit')->name('update');
        Route::patch('/{project}/archive', [ProjectController::class, 'toggleArchive'])->middleware('can:projects.archive')->name('toggleArchive');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->middleware('can:projects.delete')->name('destroy');
    });

    // بنك البرامج (مستودع ملفات Google Drive)
    Route::prefix('program-documents')->name('program_documents.')->group(function () {
        Route::post('/', [ProgramDocumentController::class, 'store'])->middleware('can:programs.create')->name('store');
        Route::put('/{programDocument}', [ProgramDocumentController::class, 'update'])->middleware('can:programs.edit')->name('update');
        Route::delete('/{programDocument}', [ProgramDocumentController::class, 'destroy'])->middleware('can:programs.delete')->name('destroy');
    });

    // تقارير العمل الشهرية
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [MonthlyReportController::class, 'index'])->middleware('can:reports.view')->name('index');
        Route::post('/', [MonthlyReportController::class, 'store'])->middleware('can:reports.create')->name('store');
        Route::get('/{report}', [MonthlyReportController::class, 'show'])->middleware('can:reports.view')->name('show');
        Route::put('/{report}', [MonthlyReportController::class, 'update'])->middleware('can:reports.edit')->name('update');
        Route::patch('/{report}/status', [MonthlyReportController::class, 'toggleStatus'])->middleware('can:reports.approve')->name('toggleStatus');
        Route::delete('/{report}', [MonthlyReportController::class, 'destroy'])->middleware('can:reports.delete')->name('destroy');
        Route::get('/{report}/export-excel', [MonthlyReportController::class, 'exportExcel'])->middleware('can:reports.export')->name('exportExcel');
        Route::post('/{report}/ai-summary', [MonthlyReportController::class, 'generateAiSummary'])->middleware('can:reports.edit')->name('aiSummary');

        // إضافة عناصر التقرير
        Route::post('/{report}/events', [ReportItemController::class, 'storeEvent'])->middleware('can:reports.edit')->name('events.store');
        Route::post('/{report}/challenges', [ReportItemController::class, 'storeChallenge'])->middleware('can:reports.edit')->name('challenges.store');
        Route::post('/{report}/priorities', [ReportItemController::class, 'storePriority'])->middleware('can:reports.edit')->name('priorities.store');
    });

    // حذف عناصر التقرير
    Route::delete('/report-events/{event}', [ReportItemController::class, 'destroyEvent'])->middleware('can:reports.edit')->name('reports.events.destroy');
    Route::delete('/report-challenges/{challenge}', [ReportItemController::class, 'destroyChallenge'])->middleware('can:reports.edit')->name('reports.challenges.destroy');
    Route::delete('/report-priorities/{priority}', [ReportItemController::class, 'destroyPriority'])->middleware('can:reports.edit')->name('reports.priorities.destroy');

    // المهام (عرض وتغيير الحالة للجميع حسب الصلاحية)
    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->middleware('can:tasks.view')->name('index');
        Route::patch('/{task}/status', [TaskController::class, 'updateStatus'])->middleware('can:tasks.status')->name('updateStatus');
    });
});

/*
|--------------------------------------------------------------------------
| إدارة المستخدمين (SuperAdmin أو Admin لديه الصلاحية)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:superAdmin,admin')->prefix('users')->name('users.')->group(function () {
    Route::get('/', [User_managementController::class, 'index'])->middleware('can:users.view')->name('index');
    Route::patch('/{user}/block', [User_managementController::class, 'block'])->middleware('can:users.block')->name('block');
    Route::delete('/{user}', [User_managementController::class, 'destroy'])->middleware('can:users.delete')->name('destroy');

    Route::prefix('{user}')->name('status.')->middleware('can:users.status')->group(function () {
        Route::patch('/accept', [StatususerController::class, 'accept'])->name('accept');
        Route::patch('/rejected', [StatususerController::class, 'rejected'])->name('rejected');
        Route::patch('/pending', [StatususerController::class, 'pending'])->name('pending');
    });
});

/*
|--------------------------------------------------------------------------
| صلاحيات حصرية لمدير النظام (SuperAdmin فقط)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:superAdmin')->group(function () {
    // إدارة المشرفين
    Route::prefix('admins')->name('admins.')->group(function () {
        Route::get('/', [Admin_managementController::class, 'index'])->name('index');
        Route::post('/', [Admin_managementController::class, 'store'])->name('store');
        Route::patch('/{admin}/block', [Admin_managementController::class, 'block'])->name('block');
        Route::delete('/{admin}', [Admin_managementController::class, 'destroy'])->name('destroy');
    });

    // إدارة الأدوار والصلاحيات (إنشاء/تعديل/حذف الأدوار + إسنادها للمشرفين والمستخدمين)
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RolePermissionController::class, 'index'])->name('index');
        Route::post('/', [RolePermissionController::class, 'store'])->name('store');
        Route::put('/{role}', [RolePermissionController::class, 'update'])->name('update');
        Route::delete('/{role}', [RolePermissionController::class, 'destroy'])->name('destroy');
        Route::patch('/assign/admin/{admin}', [RolePermissionController::class, 'assignAdmin'])->name('assignAdmin');
        Route::patch('/assign/user/{user}', [RolePermissionController::class, 'assignUser'])->name('assignUser');
    });

    // المهام (إنشاء، تعديل، حذف)
    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::post('/', [TaskController::class, 'store'])->name('store');
        Route::put('/{task}', [TaskController::class, 'update'])->name('update');
        Route::delete('/{task}', [TaskController::class, 'destroy'])->name('destroy');
    });

    // إعدادات النظام والبيانات المرجعية (حصرية لمدير النظام)
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');

        // 1) المديريات
        Route::post('/directorates', [DirectorateController::class, 'store'])->name('directorates.store');
        Route::put('/directorates/{directorate}', [DirectorateController::class, 'update'])->name('directorates.update');
        Route::delete('/directorates/{directorate}', [DirectorateController::class, 'destroy'])->name('directorates.destroy');

        // 2) المؤهلات العلمية
        Route::post('/qualifications', [QualificationController::class, 'store'])->name('qualifications.store');
        Route::put('/qualifications/{qualification}', [QualificationController::class, 'update'])->name('qualifications.update');
        Route::delete('/qualifications/{qualification}', [QualificationController::class, 'destroy'])->name('qualifications.destroy');

        // 3) المهارات
        Route::post('/skills', [SkillsController::class, 'store'])->name('skills.store');
        Route::put('/skills/{skill}', [SkillsController::class, 'update'])->name('skills.update');
        Route::delete('/skills/{skill}', [SkillsController::class, 'destroy'])->name('skills.destroy');

        // 4) الاختصاصات
        Route::post('/specializations', [SpecializationController::class, 'store'])->name('specializations.store');
        Route::put('/specializations/{specialization}', [SpecializationController::class, 'update'])->name('specializations.update');
        Route::delete('/specializations/{specialization}', [SpecializationController::class, 'destroy'])->name('specializations.destroy');
    });
});
