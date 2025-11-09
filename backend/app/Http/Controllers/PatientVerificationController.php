<?php

namespace App\Http\Controllers;

use App\Models\PatientVerificationCode;
use App\Services\PatientService;
use Illuminate\Http\Request;

class PatientVerificationController extends Controller
{
    protected $patientService;

    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }

    /**
     * Generate verification code for a patient
     *
     * @param int $patientId
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateCode($patientId)
    {
        $patient = $this->patientService->getById($patientId);

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient not found',
            ], 404);
        }

        // Delete any existing verification codes for this patient
        PatientVerificationCode::where('patient_id', $patientId)->delete();

        // Generate a unique short code
        $code = PatientVerificationCode::generateUniqueCode();

        // Create verification code record (expires in 30 days)
        $verificationCode = PatientVerificationCode::create([
            'code' => $code,
            'patient_id' => $patientId,
            'mrn' => $patient['mrn'],
            'expires_at' => now()->addDays(30),
        ]);

        // Generate the verification URL using frontend URL
        $frontendUrl = config('app.frontend_url', 'http://localhost:5175');
        $verificationUrl = $frontendUrl . '/verify-patient/' . $code;

        return response()->json([
            'success' => true,
            'data' => [
                'code' => $code,
                'url' => $verificationUrl,
                'expires_at' => $verificationCode->expires_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * Verify patient using verification code
     *
     * @param string $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function verify($code)
    {
        // Find the verification code
        $verificationCode = PatientVerificationCode::where('code', $code)->first();

        if (!$verificationCode) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification code',
            ], 400);
        }

        // Check if code is expired
        if ($verificationCode->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'Verification code has expired',
            ], 400);
        }

        // Get patient data
        $patient = $this->patientService->getById($verificationCode->patient_id);

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient not found',
            ], 404);
        }

        // Mark code as verified
        $verificationCode->markAsVerified();

        // Add photo URL if exists
        if (isset($patient['passport_photo']) && $patient['passport_photo']) {
            $patient['passport_photo_url'] = url('storage/' . $patient['passport_photo']);
        }

        // Return only basic patient information for verification
        $verificationInfo = [
            'id' => $patient['id'],
            'mrn' => $patient['mrn'],
            'name' => $patient['name'],
            'date_of_birth' => $patient['date_of_birth'],
            'gender' => $patient['gender'],
            'blood_type' => $patient['blood_type'],
            'status' => $patient['status'],
            'passport_photo_url' => $patient['passport_photo_url'] ?? null,
            'verified_at' => $verificationCode->verified_at->toIso8601String(),
        ];

        return response()->json([
            'success' => true,
            'data' => $verificationInfo,
        ]);
    }
}
