<?php

use App\Http\Controllers\TeachersController;
use App\Models\Teachers;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', ['teachers'=> Teachers::paginate(4)]);
})->name('Home');
Route::get('/test', function(){
    return view('test');
});
Route::get('/create', [TeachersController::class, 'create']);
Route::post('/store', [TeachersController::class, 'ourFileStore'])->name('store');
Route::get('/editTeacher/{id}', [TeachersController::class, 'editData'])->name('edit');
Route::post('/updateTeacher/{id}', [TeachersController::class, 'updateTeacheerData'])->name('update');
Route::delete('/deleteTeacher/{id}', [TeachersController::class, 'deleteTeacherData'])->name('delete');
