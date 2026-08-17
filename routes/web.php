<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ElectionController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\VoterController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\VotingControlController;








/*
|--------------------------------------------------------------------------
| Login Page
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('login');
})->name('login');
/*
|--------------------------------------------------------------------------
| Direct Login Page
|--------------------------------------------------------------------------
|
| GET /login directly displays resources/views/login.blade.php.
|
*/

/*

/*
*/

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


/*
*/

Route::middleware('session.role:admin')->prefix('admin')->group(function () {

    /*
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');


    /*
    */

    Route::get('/elections', [ElectionController::class, 'index'])
        ->name('admin.elections.index');

    Route::post('/elections', [ElectionController::class, 'store'])
        ->name('admin.elections.store');

    Route::post('/elections/set-active', [ElectionController::class, 'setActive'])
        ->name('admin.elections.setActive');

    Route::post('/elections/{id}/start', [ElectionController::class, 'start'])
        ->name('admin.elections.start');

    Route::post('/elections/{id}/end', [ElectionController::class, 'end'])
        ->name('admin.elections.end');

    Route::post('/elections/manage', [ElectionController::class, 'manage'])
        ->name('admin.elections.manage');

    Route::post('/elections/manage-all', [ElectionController::class, 'manageAll'])
        ->name('admin.elections.manageAll');

    Route::post('/elections/{id}/schedule', [ElectionController::class, 'updateSchedule'])
        ->name('admin.elections.updateSchedule');

    Route::delete('/elections/{id}', [ElectionController::class, 'destroy'])
        ->name('admin.elections.destroy');


    /*
    */

    Route::get('/candidates', [CandidateController::class, 'index'])
        ->name('admin.candidates.index');

    Route::post('/candidates', [CandidateController::class, 'store'])
        ->name('admin.candidates.store');

    Route::put('/candidates/{id}', [CandidateController::class, 'update'])
        ->name('admin.candidates.update');

    Route::get('/candidates/{id}/edit', [CandidateController::class, 'edit'])
        ->name('admin.candidates.edit');

    Route::delete('/candidates/{id}', [CandidateController::class, 'destroy'])
        ->name('admin.candidates.destroy');


    /*
    */

    Route::get('/voters', [VoterController::class, 'index'])
        ->name('admin.voters.index');

    Route::post('/voters/import', [VoterController::class, 'import'])
        ->name('admin.voters.import');

    Route::get('/voters/sample', [VoterController::class, 'sample'])
        ->name('admin.voters.sample');

    Route::post('/voters/destroy-all', [VoterController::class, 'destroyAll'])
        ->name('admin.voters.destroyAll');

    Route::get('/voters/detail', [VoterController::class, 'detail'])
        ->name('admin.voters.detail');

    Route::delete('/voters/{id}', [VoterController::class, 'destroy'])
        ->name('admin.voters.destroy');


    /*
    */

    Route::get('/results', [ResultController::class, 'index'])
        ->name('admin.results');


    /*
    */

    Route::post('/voting-control', [VotingControlController::class, 'manageAll'])
        ->name('admin.voting-control.manageAll');

});


/*
*/

Route::middleware('session.role:voter')->prefix('voter')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\VoterController::class, 'dashboard'])
        ->name('voter.dashboard');

    Route::get('/profile', [\App\Http\Controllers\VoterController::class, 'profile'])
        ->name('voter.profile');

    Route::get('/voting', [\App\Http\Controllers\VoterController::class, 'voting'])
        ->name('voter.voting');

    Route::post('/voting', [\App\Http\Controllers\VoterController::class, 'vote'])
        ->name('voter.vote');

    Route::get('/result', [\App\Http\Controllers\VoterController::class, 'result'])
        ->name('voter.result');

});


/*
*/

Route::get('/', function () {
    return redirect()->route('login');
});
