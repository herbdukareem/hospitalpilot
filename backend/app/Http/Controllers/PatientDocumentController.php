<?php

namespace App\Http\Controllers;

use App\Models\PatientDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PatientDocumentController extends Controller
{
    /**
     * Get all documents for a patient.
     */
    public function index($patientId)
    {
        try {
            $documents = PatientDocument::where('patient_id', $patientId)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($doc) {
                    return [
                        'id' => $doc->id,
                        'patient_id' => $doc->patient_id,
                        'filename' => $doc->filename,
                        'file_type' => $doc->file_type,
                        'file_size' => $doc->file_size,
                        'formatted_file_size' => $doc->formatted_file_size,
                        'category' => $doc->category,
                        'description' => $doc->description,
                        'file_url' => $doc->file_url,
                        'created_at' => $doc->created_at->toISOString(),
                        'updated_at' => $doc->updated_at->toISOString(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $documents,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch documents',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload a new document for a patient.
     */
    public function store(Request $request, $patientId)
    {
        $validator = Validator::make($request->all(), [
            'document' => 'required|file|max:10240', // Max 10MB
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $file = $request->file('document');

            // Generate unique filename
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Store file in patient-specific directory
            $path = $file->storeAs(
                "patients/documents/{$patientId}",
                $filename,
                'public'
            );

            // Create document record
            $document = PatientDocument::create([
                'patient_id' => $patientId,
                'filename' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'category' => $request->input('category'),
                'description' => $request->input('description'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document uploaded successfully',
                'data' => [
                    'id' => $document->id,
                    'patient_id' => $document->patient_id,
                    'filename' => $document->filename,
                    'file_type' => $document->file_type,
                    'file_size' => $document->file_size,
                    'formatted_file_size' => $document->formatted_file_size,
                    'category' => $document->category,
                    'description' => $document->description,
                    'file_url' => $document->file_url,
                    'created_at' => $document->created_at->toISOString(),
                    'updated_at' => $document->updated_at->toISOString(),
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload document',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download a specific document.
     */
    public function show($patientId, $documentId)
    {
        try {
            $document = PatientDocument::where('patient_id', $patientId)
                ->where('id', $documentId)
                ->firstOrFail();

            $filePath = storage_path('app/public/' . $document->file_path);

            if (!file_exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File not found',
                ], 404);
            }

            return response()->download($filePath, $document->filename);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to download document',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a document.
     */
    public function destroy($patientId, $documentId)
    {
        try {
            $document = PatientDocument::where('patient_id', $patientId)
                ->where('id', $documentId)
                ->firstOrFail();

            // Delete file from storage
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            // Delete database record
            $document->delete();

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete document',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
