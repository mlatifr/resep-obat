<?php

namespace App\Services;

use App\Models\Examination;
use App\Models\Patient;
use App\Models\VitalSigns;
use Illuminate\Support\Facades\Storage;

class ExaminationService
{
    private AuditService $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    /**
     * Create a new examination
     */
    public function createExamination(
        int $patientId,
        int $doctorId,
        array $data,
        ?array $vitalSigns = null,
        ?\Illuminate\Http\UploadedFile $file = null
    ): Examination {
        $examination = Examination::create([
            'patient_id' => $patientId,
            'doctor_id' => $doctorId,
            'examination_date' => $data['examination_date'],
            'findings' => $data['findings'] ?? null,
            'file_path' => null,
            'status' => 'draft',
        ]);

        // Handle file upload
        if ($file) {
            $examination->file_path = $file->store('examinations', 'private');
            $examination->save();
        }

        // Create vital signs if provided
        if ($vitalSigns) {
            VitalSigns::create(array_merge(['examination_id' => $examination->id], $vitalSigns));
        }

        $this->auditService->log(
            $examination,
            'created',
            null,
            $this->getModelChanges($examination)
        );

        return $examination;
    }

    /**
     * Update an examination
     */
    public function updateExamination(Examination $examination, array $data, ?array $vitalSigns = null): Examination
    {
        $oldValues = $this->getModelChanges($examination);

        $examination->update([
            'examination_date' => $data['examination_date'] ?? $examination->examination_date,
            'findings' => $data['findings'] ?? $examination->findings,
        ]);

        // Update vital signs if provided
        if ($vitalSigns) {
            if ($examination->vitalSigns) {
                $examination->vitalSigns->update($vitalSigns);
            } else {
                VitalSigns::create(array_merge(['examination_id' => $examination->id], $vitalSigns));
            }
        }

        $this->auditService->log(
            $examination,
            'updated',
            $oldValues,
            $this->getModelChanges($examination)
        );

        return $examination;
    }

    /**
     * Complete an examination
     */
    public function completeExamination(Examination $examination): Examination
    {
        $oldValues = $this->getModelChanges($examination);

        $examination->update(['status' => 'completed']);

        $this->auditService->log(
            $examination,
            'updated',
            $oldValues,
            $this->getModelChanges($examination)
        );

        return $examination;
    }

    /**
     * Get model attributes for audit logging
     */
    private function getModelChanges(Examination $examination): array
    {
        return $examination->attributesToArray();
    }
}
