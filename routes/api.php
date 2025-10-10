
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

Route::post('/login', [LoginController::class, 'login']);



// ✅ Rutas protegidas con JWT
Route::middleware('jwt:api')->group(function () {
    Route::get('/profiles', [App\Http\Controllers\Users\ProfileController::class, 'index']);
    Route::get('/roles', [App\Http\Controllers\Users\RolController::class, 'index']);
    Route::get('/check-token', function () {
        return response()->json(['valid' => true]);
    });
});




Route::middleware(['module:users','jwt:api'])->group(function () {
  
    Route::post('/register', [App\Http\Controllers\Users\UserController::class, 'register']);
    Route::get('/users', [App\Http\Controllers\Users\UserController::class, 'index']);
    Route::put('/users/{id}', [App\Http\Controllers\Users\UserController::class, 'update']);
    Route::delete('/users/{id}', [App\Http\Controllers\Users\UserController::class, 'delete']);
    Route::put('/reset-password/{id}', [App\Http\Controllers\Users\UserController::class, 'resetPassword']); 

    
});





Route::middleware(['module:auditoria', 'jwt:api'])->group(function () {
  
    Route::get('/loginHistory', [App\Http\Controllers\Auth\LoginHistoryController::class, 'index']);
    
});

    

Route::get('/reportes/{reporte}/{format}', [App\Http\Controllers\Reports\ReportsController::class, 'generate']);