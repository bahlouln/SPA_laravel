<?php
use App\Http\Controllers\CalendrierController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategorieServiceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\UtilisateurController;


//Route::resource('rendezvous', CalendrierController::class);

// Routes protégées
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('home');
    Route::resource('calendar', CalendarController::class);
    Route::patch('calendar/update/{id}', [CalendarController::class, 'update'])->name('calendar.update');
    Route::resource('categorieService', CategorieServiceController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('personnels', PersonnelController::class);
    


}); Route::resource('users', UtilisateurController::class);


// Routes d'authentification
Route::controller(UtilisateurController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->name('logout');
});
