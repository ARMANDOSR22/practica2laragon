<?php
use App\Http\Controllers\UsuariosController;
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

Route::get('/', function () {
    return view('welcome');

//Route::post('/registrar', [RegisterController::class, 'registrar']);
});
Route::get('/registrar', [UsuariosController::class, 'mostrarRegistro'])->name('mostrar-registro');
Route::post('/registrar', [UsuariosController::class, 'hacerRegistro'])->name('hacer-registro');