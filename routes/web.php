<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MonthlyReportController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\ProgramDocumentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportItemController;
use App\Http\Controllers\StatususerController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TalentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Models\superAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');



/////////////////index
//Route::get('index', [UserController::class, 'index'])->name('index');
//Route::get('index', [AdminController::class, 'index'])->name('index');


route::get('talent.index', [TalentController::class, 'index'])->name('talent.index');
route::get('talent.create', [TalentController::class, 'create'])->name('talent.create');
Route::get('/talent/{talent}/edit', [TalentController::class, 'edit'])->name('talent.edit');
Route::put('/talent/{talent}', [TalentController::class, 'update'])->name('talent.update');
Route::get('/talent', [TalentController::class, 'index'])->name('talent.index');
Route::patch('/talent/{talent}/status', [TalentController::class, 'updateStatus'])->name('talent.updateStatus');


Route::get('/profile', [PersonalController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [PersonalController::class, 'update'])->name('profile.update');

////
Route::get('/attachments', [AttachmentController::class, 'index'])->name('attachments.index');
Route::post('/attachments', [AttachmentController::class, 'store'])->name('attachments.store');
Route::put('/attachments/{attachment}', [AttachmentController::class, 'update'])->name('attachments.update');
Route::delete('/attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');
////
Route::patch('/users/{user}/block', [UserController::class, 'block'])->name('users.block');
/////





Route::get('/users', [User_managementController::class, 'index'])->name('users.index');
Route::patch('/users/{user}/block', [User_managementController::class, 'block'])->name('users.block');
Route::delete('/users/{user}', [User_managementController::class, 'destroy'])->name('users.destroy');

Route::patch('/users/{user}/accept', [StatususerController::class, 'accept'])->name('users.status.accept');
Route::patch('/users/{user}/rejected', [StatususerController::class, 'rejected'])->name('users.status.rejected');
Route::patch('/users/{user}/pending', [StatususerController::class, 'pending'])->name('users.status.pending');



Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth:superAdmin,admin,user')->group(function () {
    Route::get('index', [SuperAdminController::class, 'index'])->name('index');
});



Route::middleware(['auth:superAdmin'])->group(function () {
    Route::get('/admins', [Admin_managementController::class, 'index'])->name('admins.index');
    Route::patch('/admins/{admin}/block', [Admin_managementController::class, 'block'])->name('admins.block');
    Route::delete('/admins/{admin}', [Admin_managementController::class, 'destroy'])->name('admins.destroy');
});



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


// بنك المشاريع
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
Route::patch('/projects/{project}/archive', [ProjectController::class, 'toggleArchive'])->name('projects.toggleArchive');
Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

// بنك البرامج (مستودع ملفات Google Drive)
Route::post('/program-documents', [ProgramDocumentController::class, 'store'])->name('program_documents.store');
Route::put('/program-documents/{programDocument}', [ProgramDocumentController::class, 'update'])->name('program_documents.update');
Route::delete('/program-documents/{programDocument}', [ProgramDocumentController::class, 'destroy'])->name('program_documents.destroy');




// تقارير العمل الشهرية
Route::get('/reports', [MonthlyReportController::class, 'index'])->name('reports.index');
Route::post('/reports', [MonthlyReportController::class, 'store'])->name('reports.store');
Route::get('/reports/{report}', [MonthlyReportController::class, 'show'])->name('reports.show');
Route::put('/reports/{report}', [MonthlyReportController::class, 'update'])->name('reports.update');
Route::patch('/reports/{report}/status', [MonthlyReportController::class, 'toggleStatus'])->name('reports.toggleStatus');
Route::delete('/reports/{report}', [MonthlyReportController::class, 'destroy'])->name('reports.destroy');

// عناصر التقرير (أنشطة، اجتماعات، تحديات، أولويات)
Route::post('/reports/{report}/events', [ReportItemController::class, 'storeEvent'])->name('reports.events.store');
Route::delete('/report-events/{event}', [ReportItemController::class, 'destroyEvent'])->name('reports.events.destroy');

Route::post('/reports/{report}/challenges', [ReportItemController::class, 'storeChallenge'])->name('reports.challenges.store');
Route::delete('/report-challenges/{challenge}', [ReportItemController::class, 'destroyChallenge'])->name('reports.challenges.destroy');

Route::post('/reports/{report}/priorities', [ReportItemController::class, 'storePriority'])->name('reports.priorities.store');
Route::delete('/report-priorities/{priority}', [ReportItemController::class, 'destroyPriority'])->name('reports.priorities.destroy');


Route::get('/reports/{report}/export-excel', [MonthlyReportController::class, 'exportExcel'])
    ->name('reports.exportExcel');


// 1. صلاحيات مشتركة (الكل يشوف مهامه، والأدمن واليوزر يغيّروا الحالة فقط)
Route::middleware('auth:superAdmin,admin,user')->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
});

// 2. صلاحيات حصرية للـ SuperAdmin فقط (إنشاء، تعديل، حذف)
Route::middleware('auth:superAdmin')->group(function () {
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});
