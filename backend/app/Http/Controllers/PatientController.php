<?php

namespace App\Http\Controllers;

use App\Services\PatientService;
use Illuminate\Http\Request;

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
            'email' => 'required|email|unique:patients',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'nullable|integer|in:1,2,3',
            'blood_type' => 'nullable|integer|in:1,2,3,4,5,6,7,8',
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
            'status' => 'nullable|integer|in:1,2,3',
            'notes' => 'nullable|string',
        ]);

        $patient = $this->patientService->create($validated);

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
            'email' => 'sometimes|required|email|unique:patients,email,' . $id,
            'phone' => 'sometimes|required|string|max:20',
            'date_of_birth' => 'sometimes|required|date',
            'gender' => 'nullable|integer|in:1,2,3',
            'blood_type' => 'nullable|integer|in:1,2,3,4,5,6,7,8',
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
            'status' => 'nullable|integer|in:1,2,3',
            'notes' => 'nullable|string',
        ]);

        $updatedPatient = $this->patientService->update($id, $validated);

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

        $this->patientService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Patient deleted successfully',
        ]);
    }
}
