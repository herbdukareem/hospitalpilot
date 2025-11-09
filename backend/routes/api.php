<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientDocumentController;
use App\Http\Controllers\PatientVerificationController;
use App\Http\Controllers\CountryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication Routes
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});

// Public Routes (no authentication required)
// Patient Verification - Public access for QR code scanning
Route::get('/verify-patient/{code}', [PatientVerificationController::class, 'verify']);

// Protected Routes
Route::middleware(['auth:sanctum', 'institution'])->group(function () {
    // Patient Management Routes
    Route::apiResource('patients', PatientController::class);

    // Patient Document Routes
    Route::get('patients/{patientId}/documents', [PatientDocumentController::class, 'index']);
    Route::post('patients/{patientId}/documents', [PatientDocumentController::class, 'store']);
    Route::get('patients/{patientId}/documents/{documentId}', [PatientDocumentController::class, 'show']);
    Route::delete('patients/{patientId}/documents/{documentId}', [PatientDocumentController::class, 'destroy']);

    // Patient Verification Code Generation (protected)
    Route::get('patients/{patientId}/verification-code', [PatientVerificationController::class, 'generateCode']);

    // Country and State Routes
    Route::get('countries', [CountryController::class, 'index']);
    Route::get('countries/{id}', [CountryController::class, 'show']);
    Route::get('countries/{countryId}/states', [CountryController::class, 'getStates']);
});

