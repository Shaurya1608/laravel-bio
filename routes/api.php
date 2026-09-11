<?php

use Illuminate\Http\Request;
use App\Http\Controllers\ApiKeyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\StallController;
use Illuminate\Support\Facades\DB; // DB Class import


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/get-lead', function (Request $request) {
    $lead = DB::table('sponsorships')->where('id', $request->id)->first();
    if (!$lead) return response()->json([], 404);
    return response()->json($lead);
});

Route::get('/available-stalls', [StallController::class, 'available']);

Route::get('/validate-api', [ApiKeyController::class, 'validateKey']);
Route::get('/users/sample-excel', function () {
    return response()->download(public_path('samples/users_import_sample.xlsx'));
});

Route::any('/quality-management',[ApiKeyController::class,'qualityManagement']);
Route::post('/send-message-91-sms',[ApiKeyController::class,'sendMessage']);

Route::post('/users/import', [UserController::class, 'importUsers']);

Route::get('/users/list', [UserController::class, 'list']);
Route::get('/users/by-id/{id}', [UserController::class, 'show']);
Route::post('/users/save', [UserController::class, 'save']);
Route::post('/users/delete', [UserController::class, 'delete']);

Route::get('/roles/list', [RolePermissionController::class, 'getRoles']);
Route::get('/permissions/all', [RolePermissionController::class, 'getAllPermissions']);
Route::get('/permissions/by-role/{id}', [RolePermissionController::class, 'getByRole']);
Route::post('/permissions/save-role', [RolePermissionController::class, 'saveRolePermissions']);

Route::get('/tasks', [TaskController::class, 'index']);
Route::get('/tasks/unassigned', [TaskController::class, 'unassigned']);
Route::post('/task/save', [TaskController::class, 'save']);
Route::post('/task/assign', [TaskController::class, 'assign']);
Route::get('/assignments', [TaskController::class, 'assignments']);
Route::get('/task/users/{role}', [TaskController::class, 'getUsersByRole']);
