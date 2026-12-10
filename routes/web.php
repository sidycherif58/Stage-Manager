<?php
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentTaskAssignmentController;
use App\Http\Controllers\Admin\SupervisorController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Stagiaire\DashboardController;
use App\Http\Controllers\Stagiaire\ParcoursController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\SubmissionReviewController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Encadrant\DashboardController as EncadrantDashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FinalEvaluationController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', fn () => redirect()->route('espace'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group( function () {

    Route::get('/espace', function (){
        $user=Auth::user();
        return match($user->role){
            'admin' => redirect()->route('admin.dashboard'),
            'encadrant' => redirect()->route('encadrant.dashboard'),
            default => redirect()->route('stagiaire.dashboard'),
        };
    })->name("espace");

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/lues', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}', [NotificationController::class, 'read'])->name('notifications.read');
    Route::get('/rapports/{enrollment}', [ReportController::class, 'report'])->name('reports.student');
    Route::get('/attestations/{enrollment}', [ReportController::class, 'certificate'])->name('reports.certificate');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('stagiaires', StudentController::class)->parameters(['stagiaires' => 'student'])->names('students')->except(['show', 'destroy']);
        Route::get('stagiaires/{student}/taches', [StudentTaskAssignmentController::class, 'edit'])->name('students.tasks.edit');
        Route::put('stagiaires/{student}/inscriptions/{enrollment}/taches', [StudentTaskAssignmentController::class, 'update'])->name('students.tasks.update');
        Route::patch('stagiaires/{student}/statut', [StudentController::class, 'toggleStatus'])->name('students.toggle');
        Route::post('stagiaires/{student}/mot-de-passe', [StudentController::class, 'resetPassword'])->name('students.password');
        Route::resource('encadrants', SupervisorController::class)->parameters(['encadrants' => 'supervisor'])->names('supervisors')->only(['index', 'create', 'store']);
        Route::post('encadrants/{supervisor}/mot-de-passe', [SupervisorController::class, 'resetPassword'])->name('supervisors.password');

        Route::resource('inscriptions', EnrollmentController::class)->parameters(['inscriptions' => 'enrollment'])->names('enrollments')->except(['show', 'destroy']);

        Route::resource('programmes', ProgramController::class)->parameters(['programmes' => 'program'])->names('programs');

        Route::get('programmes/{program}/modules/create', [ModuleController::class, 'create'])->name('modules.create');
        Route::post('programmes/{program}/modules', [ModuleController::class, 'store'])->name('modules.store');
        Route::get('modules/{module}/edit', [ModuleController::class, 'edit'])->name('modules.edit');
        Route::put('modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
        Route::delete('modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');

        Route::get('modules/{module}/taches/create', [TaskController::class, 'create'])->name('tasks.create');
        Route::post('modules/{module}/taches', [TaskController::class, 'store'])->name('tasks.store');
        Route::get('taches/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
        Route::put('taches/{task}', [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('taches/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
        Route::get('taches/{task}/consigne', [TaskController::class, 'downloadInstruction'])->name('tasks.instructions');
    });

    Route::middleware('role:encadrant')->prefix('encadrant')->name('encadrant.')->group(function () {
        Route::get('/', [EncadrantDashboardController::class, 'index'])->name('dashboard');
        Route::get('modules/{module}/taches/create', [TaskController::class, 'create'])->name('tasks.create');
        Route::post('modules/{module}/taches', [TaskController::class, 'store'])->name('tasks.store');
        Route::get('taches/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
        Route::put('taches/{task}', [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('taches/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
        Route::get('taches/{task}/consigne', [TaskController::class, 'downloadInstruction'])->name('tasks.instructions');
    });

    Route::middleware('role:admin,encadrant')->prefix('evaluations')->name('reviews.')->group(function () {
        Route::get('soumissions', [SubmissionReviewController::class, 'index'])->name('index');
        Route::patch('soumissions/{submission}', [SubmissionReviewController::class, 'update'])->name('update');
        Route::get('fichiers/{file}', [SubmissionReviewController::class, 'download'])->name('files.download');
        Route::get('finale/{enrollment}', [FinalEvaluationController::class, 'edit'])->name('final.edit');
        Route::patch('finale/{enrollment}', [FinalEvaluationController::class, 'update'])->name('final.update');
    });

    Route::middleware('role:stagiaire')->prefix('stagiaire')->name('stagiaire.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('inscriptions/{enrollment}', [ParcoursController::class, 'show'])->name('parcours');
        Route::get('inscriptions/{enrollment}/taches/{task}', [ParcoursController::class, 'task'])->name('tasks.show');
        Route::post('inscriptions/{enrollment}/taches/{task}/commencer', [ParcoursController::class, 'start'])->name('tasks.start');
        Route::get('inscriptions/{enrollment}/taches/{task}/consigne', [ParcoursController::class, 'downloadInstruction'])->name('tasks.instructions');
        Route::get('inscriptions/{enrollment}/taches/{task}/soumissions', [SubmissionController::class, 'create'])->name('submissions.create');
        Route::post('inscriptions/{enrollment}/taches/{task}/soumissions', [SubmissionController::class, 'store'])->name('submissions.store');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
