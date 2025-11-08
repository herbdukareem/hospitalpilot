<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class PatientService
{
    protected $dataFile = 'patients.json';
    protected $storagePath = 'storage/app/';

    public function __construct()
    {
        $this->ensureDataFileExists();
    }

    /**
     * Get all patients
     */
    public function getAll(): Collection
    {
        $data = $this->readData();
        return collect($data['patients'] ?? []);
    }

    /**
     * Get patient by ID
     */
    public function getById($id)
    {
        $patients = $this->getAll();
        return $patients->firstWhere('id', $id);
    }

    /**
     * Create a new patient
     */
    public function create(array $data)
    {
        $fileData = $this->readData();
        $patients = $fileData['patients'] ?? [];

        $id = count($patients) > 0 ? max(array_column($patients, 'id')) + 1 : 1;
        $mrn = 'MRN-' . date('Y') . '-' . str_pad($id, 6, '0', STR_PAD_LEFT);

        $patient = array_merge($data, [
            'id' => $id,
            'mrn' => $mrn,
            'status' => $data['status'] ?? 'active',
            'created_at' => now()->toIso8601String(),
            'updated_at' => now()->toIso8601String(),
        ]);

        $patients[] = $patient;
        $this->writeData(['patients' => $patients]);

        return $patient;
    }

    /**
     * Update a patient
     */
    public function update($id, array $data)
    {
        $fileData = $this->readData();
        $patients = $fileData['patients'] ?? [];

        $key = array_search($id, array_column($patients, 'id'));

        if ($key === false) {
            return null;
        }

        $patients[$key] = array_merge($patients[$key], $data, [
            'updated_at' => now()->toIso8601String(),
        ]);

        $this->writeData(['patients' => $patients]);

        return $patients[$key];
    }

    /**
     * Delete a patient
     */
    public function delete($id): bool
    {
        $fileData = $this->readData();
        $patients = $fileData['patients'] ?? [];

        $key = array_search($id, array_column($patients, 'id'));

        if ($key === false) {
            return false;
        }

        unset($patients[$key]);
        $this->writeData(['patients' => array_values($patients)]);

        return true;
    }

    /**
     * Read data from file
     */
    protected function readData(): array
    {
        $path = $this->getFilePath();

        if (!file_exists($path)) {
            return ['patients' => []];
        }

        $content = file_get_contents($path);
        return json_decode($content, true) ?? ['patients' => []];
    }

    /**
     * Write data to file
     */
    protected function writeData(array $data): void
    {
        $path = $this->getFilePath();
        $dir = dirname($path);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Get file path
     */
    protected function getFilePath(): string
    {
        return base_path('storage/app/' . $this->dataFile);
    }

    /**
     * Ensure data file exists
     */
    protected function ensureDataFileExists(): void
    {
        $path = $this->getFilePath();
        $dir = dirname($path);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (!file_exists($path)) {
            file_put_contents($path, json_encode(['patients' => []], JSON_PRETTY_PRINT));
        }
    }
}

