<?php

namespace App\Http\Controllers;

use App\Enums\BloodType;
use App\Enums\PatientGender;
use App\Enums\PatientStatus;
use App\Services\PatientService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    protected $patientService;

    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = $this->patientService->getAll();

        // Add photo URL to each patient
        $patients = $patients->map(function ($patient) {
            if (isset($patient['passport_photo']) && $patient['passport_photo']) {
                $patient['passport_photo_url'] = url('storage/' . $patient['passport_photo']);
            }
            return $patient;
        });

        return response()->json([
            'success' => true,
            'data' => $patients,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:patients', // Made optional
            'passport_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'nullable|string', // Accept string values
            'blood_type' => 'nullable|string', // Accept string values
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state_id' => 'nullable|exists:states,id',
            'postal_code' => 'nullable|string|max:20',
            'country_id' => 'nullable|exists:countries,id',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'allergies' => 'nullable|string',
            'chronic_conditions' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'status' => 'nullable|string', // Accept string values
            'notes' => 'nullable|string',
        ]);

        // Handle photo upload
        if ($request->hasFile('passport_photo')) {
            $validated['passport_photo'] = $this->handlePhotoUpload($request->file('passport_photo'));
        }

        // Convert string enum values to integers
        $validated = $this->convertEnumFields($validated);

        $patient = $this->patientService->create($validated);

        // Add photo URL to response
        if (isset($patient['passport_photo']) && $patient['passport_photo']) {
            $patient['passport_photo_url'] = url('storage/' . $patient['passport_photo']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Patient created successfully',
            'data' => $patient,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $patient = $this->patientService->getById($id);

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient not found',
            ], 404);
        }

        // Add photo URL to response if photo exists
        if (isset($patient['passport_photo']) && $patient['passport_photo']) {
            $patient['passport_photo_url'] = url('storage/' . $patient['passport_photo']);
        }

        return response()->json([
            'success' => true,
            'data' => $patient,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $patient = $this->patientService->getById($id);

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient not found',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'nullable|email|unique:patients,email,' . $id, // Made optional
            'passport_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'phone' => 'sometimes|required|string|max:20',
            'date_of_birth' => 'sometimes|required|date',
            'gender' => 'nullable|string', // Accept string values
            'blood_type' => 'nullable|string', // Accept string values
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state_id' => 'nullable|exists:states,id',
            'postal_code' => 'nullable|string|max:20',
            'country_id' => 'nullable|exists:countries,id',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'allergies' => 'nullable|string',
            'chronic_conditions' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'status' => 'nullable|string', // Accept string values
            'notes' => 'nullable|string',
        ]);

        // Handle photo upload
        if ($request->hasFile('passport_photo')) {
            // Delete old photo if exists
            if (isset($patient['passport_photo']) && $patient['passport_photo']) {
                $this->deletePhoto($patient['passport_photo']);
            }
            $validated['passport_photo'] = $this->handlePhotoUpload($request->file('passport_photo'));
        }

        // Convert string enum values to integers
        $validated = $this->convertEnumFields($validated);

        $updatedPatient = $this->patientService->update($id, $validated);

        // Add photo URL to response
        if (isset($updatedPatient['passport_photo']) && $updatedPatient['passport_photo']) {
            $updatedPatient['passport_photo_url'] = url('storage/' . $updatedPatient['passport_photo']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Patient updated successfully',
            'data' => $updatedPatient,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $patient = $this->patientService->getById($id);

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient not found',
            ], 404);
        }

        // Delete photo if exists
        if (isset($patient['passport_photo']) && $patient['passport_photo']) {
            $this->deletePhoto($patient['passport_photo']);
        }

        $this->patientService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Patient deleted successfully',
        ]);
    }

    /**
     * Convert string enum values to integers
     *
     * @param array $data
     * @return array
     */
    private function convertEnumFields(array $data): array
    {
        // Convert gender from string to integer
        if (isset($data['gender']) && is_string($data['gender'])) {
            $genderValue = PatientGender::fromString($data['gender']);
            if ($genderValue !== null) {
                $data['gender'] = $genderValue;
            } else {
                // If invalid string, remove it to let validation handle it
                unset($data['gender']);
            }
        }

        // Convert blood_type from string to integer
        if (isset($data['blood_type']) && is_string($data['blood_type'])) {
            $bloodTypeValue = BloodType::fromString($data['blood_type']);
            if ($bloodTypeValue !== null) {
                $data['blood_type'] = $bloodTypeValue;
            } else {
                // If invalid string, remove it to let validation handle it
                unset($data['blood_type']);
            }
        }

        // Convert status from string to integer
        if (isset($data['status']) && is_string($data['status'])) {
            $statusValue = PatientStatus::fromString($data['status']);
            if ($statusValue !== null) {
                $data['status'] = $statusValue;
            } else {
                // If invalid string, remove it to let validation handle it
                unset($data['status']);
            }
        }

        return $data;
    }

    /**
     * Handle photo upload
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string
     */
    private function handlePhotoUpload($file): string
    {
        // Generate unique filename
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        // Store file in storage/app/public/patients/photos
        $path = $file->storeAs('patients/photos', $filename, 'public');

        return $path;
    }

    /**
     * Delete photo from storage
     *
     * @param string $path
     * @return void
     */
    private function deletePhoto(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
