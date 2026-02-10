<?php

use App\Models\Attendance;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoterController;
use App\Http\Controllers\VotingController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ViolationController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\VotingResultController;
use App\Http\Controllers\ActivitySessionController;
use App\Http\Controllers\CurriculumSubjectController;
use App\Http\Controllers\StudentPermissionController;


Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::resource('violations', ViolationController::class);
    Route::resource('students', StudentController::class);
    Route::get('students/{student}/pdf', [StudentController::class, 'exportPdf'])->name('students.pdf');
    Route::get('/students/{student}/warning/{level}', [StudentController::class, 'printWarning'])
        ->name('students.warning');

    Route::resource('schedules', ScheduleController::class);
    Route::get('/schedule/pdf/{major_id}', [ScheduleController::class, 'pdf'])
        ->name('schedule.pdf');
    Route::resource('periods', PeriodeController::class);
    Route::patch('/periods/{id}/active', [PeriodeController::class, 'setActive'])
        ->name('periods.active');

        
    
    Route::resource('classrooms', ClassroomController::class);
    Route::get('/violations/create-kolektif', [ViolationController::class, 'createKolektif'])->name('violations.createKolektif');
    Route::post('/violations/store-kolektif', [ViolationController::class, 'storeKolektif'])->name('violations.store-kolektif');



Route::post('/violations/store-kolektif', [ViolationController::class, 'storeKolektif'])
    ->name('violations.storeKolektif');



Route::get('/classrooms/{classrooms}/create-kolektif', [ClassroomController::class, 'createKolektif'])
        ->name('classrooms.create-kolektif');
    Route::post('/classrooms/store-kolektif', [ClassroomController::class, 'storeKolektif'])
        ->name('classrooms.store-kolektif');
Route::delete('/classrooms/{classroom}/students/{student}', [ClassroomController::class, 'removeStudent'])
    ->name('classrooms.removeStudent');
    Route::get('/classrooms/{classroom}/pdf', [ClassroomController::class, 'exportPdf'])
        ->name('classrooms.pdf');

    Route::prefix('students')->group(function () {
        Route::get('{student}/edit-classroom', [ClassroomController::class, 'editClassroom'])
            ->name('students.editClassroom');
        Route::put('{student}/update-classroom', [ClassroomController::class, 'updateClassroom'])
            ->name('students.updateClassroom');
    });



    // List data kolektif
    Route::get('/pelanggaran/kolektif', [ViolationController::class, 'kolektifIndex'])->name('violation.kolektif');

    // Cetak PDF
    Route::get('/pelanggaran/kolektif/{kode}/cetak', [ViolationController::class, 'cetakKolektif']);



    Route::get('/attendance/scan', function () {
        return view('attendance.scan', ['schedule_id' => 1]); // default schedule_id
    });

    Route::post('/attendance/scan', [AttendanceController::class, 'scan'])
        ->name('attendance.scan');
    Route::get('/students/{student}/generate-barcode', [StudentController::class, 'generateBarcode'])
        ->name('students.generateBarcode');
    Route::resource('schedules', ScheduleController::class);
    Route::get('/major/{major}/schedule/pdf', [ScheduleController::class, 'pdf'])
        ->name('major.schedule.pdf');

    Route::get('/schedules/print/class', [ScheduleController::class, 'printByClass'])
        ->name('schedules.printByClass');
    Route::resource('curriculums', CurriculumController::class);
    Route::resource('curriculum-subject', App\Http\Controllers\CurriculumSubjectController::class);

    Route::get(
        '/curriculum-subject/collective/create',
        [CurriculumSubjectController::class, 'createCollective']
    )->name('curriculum-subject.collective.create');

    Route::post(
        '/curriculum-subject/collective/store',
        [CurriculumSubjectController::class, 'storeCollective']
    )->name('curriculum-subject.storeCollective');

    Route::delete(
        '/pelanggaran/kolektif/{kode_registrasi}',
        [ViolationController::class, 'destroyKolektif']
    )->name('pelanggaran.kolektif.destroy');

    Route::prefix('students')->name('students.')->group(function () {

        Route::post(
            '{student}/generate-qr',
            [StudentController::class, 'generateQr']
        )->name('generate-qr');

        Route::post(
            '{student}/regenerate-qr',
            [StudentController::class, 'regenerateQr']
        )->name('regenerate-qr');
    });
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post(
        '/students/generate-qr-all',
        [StudentController::class, 'generateQrAll']
    )->name('students.generateQrAll');
    Route::get(
        '/classrooms/{classroom}/kartu-akses',
        [ClassroomController::class, 'kartuAkses']
    )->name('classrooms.kartuAkses');
    Route::patch(
        '/activities/{activity}/toggle',
        [ActivityController::class, 'toggle']
    )->name('activities.toggle');

    Route::get('/attendance/data', [AttendanceController::class, 'data'])
        ->name('attendance.data');

    // Profile Routes
    Route::resource('activities', ActivityController::class);


    Route::prefix('activities/{activity}')
        ->name('activities.')
        ->group(function () {

            Route::get('sessions', [ActivitySessionController::class, 'index'])
                ->name('sessions.index');

            Route::post('sessions', [ActivitySessionController::class, 'store'])
                ->name('sessions.store');
        });

    Route::prefix('activities/{activity}')->group(function () {
        Route::get('sessions', [ActivitySessionController::class, 'index'])
            ->name('activities.sessions.index');

        Route::post('sessions', [ActivitySessionController::class, 'store'])
            ->name('activities.sessions.store');
    });

    Route::get('activity-sessions/{activitySession}/edit', [ActivitySessionController::class, 'edit'])
        ->name('activity-sessions.edit');

    Route::put('activity-sessions/{activitySession}', [ActivitySessionController::class, 'update'])
        ->name('activity-sessions.update');

    Route::delete('activity-sessions/{activitySession}', [ActivitySessionController::class, 'destroy'])
        ->name('activity-sessions.destroy');
    Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy'])
        ->name('attendance.destroy');

    Route::post('/attendance/set-status', [AttendanceController::class, 'setStatus'])
        ->name('attendance.setStatus');

    Route::get('/attendance/table', function () {
        $presensi = Attendance::with('student')
            ->whereDate('created_at', today())
            ->latest()->get();
        return view('attendance.partials.table', compact('presensi'));
    })->name('attendance.table');


    Route::get('activity-sessions', [ActivitySessionController::class, 'index'])
        ->name('activity-sessions.index');
    Route::resource('activity-sessions', ActivitySessionController::class);
    // Route::get('/permission/scan', [StudentPermissionController::class, 'scan'])->name('permission.scan');
    Route::post('/activity-sessions', [ActivitySessionController::class, 'store'])
        ->name('activity-sessions.store');
    Route::delete('/activity-session/{activitySession}', [ActivitySessionController::class, 'destroy'])
        ->name('activity-session.destroy');


    Route::get('/permission/scan', [StudentPermissionController::class, 'index'])->name('permission.index');
    Route::post('/permission/scan', [StudentPermissionController::class, 'scan'])->name('permission.scan');
    Route::delete('/permissions/{id}', [StudentPermissionController::class, 'destroy'])
        ->name('permissions.destroy');
    Route::put('/activity-session/{activitySession}', [ActivitySessionController::class, 'update'])
        ->name('activity-session.update');



    // votting routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/voting', [VotingController::class, 'index'])->name('voting.index');
        Route::post('/voting', [VotingController::class, 'vote'])->name('voting.vote');
    });
    Route::get('/scan', [VotingController::class, 'scanForm'])->name('scan.form');
    Route::post('/scan-login', [VotingController::class, 'scanLogin'])->name('scan.login');

    Route::get('/vote', [VotingController::class, 'index'])->name('vote.index');
    Route::post('/vote', [VotingController::class, 'vote'])->name('vote.store');
    // voting result routes
    Route::get('/voting-results', [VotingResultController::class, 'index'])
        ->name('voting_results.index');

    Route::delete('/voting-results/{id}', [VotingResultController::class, 'destroy'])
        ->name('voting_results.destroy');



    // candidate routes

    Route::resource('candidates', CandidateController::class);
    // route voter
    Route::resource('voters', \App\Http\Controllers\VoterController::class)
        ->middleware(['auth']);
    // impoer voter
    Route::post('/voters/import-current-period', [VoterController::class, 'importOrSyncVotersFromCurrentPeriod'])
        ->name('voters.import-current-period');
    Route::post('/voters/clear-current-period', [VoterController::class, 'clearVotersFromCurrentPeriod'])
        ->name('voters.clear-current-period');
    Route::post('/voters/sync-teachers', [VoterController::class, 'importOrSyncTeacherVotersFromCurrentPeriod'])
        ->name('voters.sync.teachers');


    Route::get('/voter/export-pdf', [VoterController::class, 'exportPdf'])->name('voters.export.pdf');






    // route periode
    // web.php
    Route::post('/set-period', [PeriodeController::class, 'setActive'])
        ->name('period.set')
        ->middleware('auth');


    // Theacher
    Route::resource('teachers', TeacherController::class);
    Route::post('/teachers/generate-nip', [TeacherController::class, 'generateNip'])
        ->name('teachers.generate-nip');
    Route::post(
        '/teachers/{teacher}/generate-barcode',
        [TeacherController::class, 'generateBarcode']
    )
        ->name('teachers.generate-barcode');
    Route::post('/teachers/generate-barcode-bulk', [TeacherController::class, 'generateBarcodeBulk'])
        ->name('teachers.generate-barcode-bulk');
    Route::get('/teachers/{teacher}/card', [TeacherController::class, 'downloadCard'])
        ->name('teachers.card');
    Route::get('/teachers/cards/download', [TeacherController::class, 'downloadAllCards'])
        ->name('teachers.cards.download');




















































































    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
