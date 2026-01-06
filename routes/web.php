<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\adminController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Closure Function

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/about/{id?}', function (?string $id = null) {
//     return view('about', ['data' => $id]);
// });

// Route::get('/contact-us', function () {
//     return view('contact');
// });

//Client Side Routes
Route::get("/", [HomeController::class, "index"]);
Route::get("/test", [HomeController::class, "test"]);
Route::get("/crud", [HomeController::class, "crud"]);
Route::post("/insert", [HomeController::class, "insert"])->name('insert');
Route::get("/show/{id}", [HomeController::class, "show"]);


Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Admin Routes
    Route::get("/admin", [adminController::class, "index"]);
    Route::get("/admin/addUser", [adminController::class, "addUser"]);
    Route::get("/admin/editUser", [adminController::class, "editUser"]);
});
