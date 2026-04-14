<?php

namespace App\Services;

use App\Models\Prescription;
use App\Models\PrescriptionItem;

class PrescriptionService
{
    private AuditService $auditService;
    private MedicineService $medicineService;

    public function __construct(AuditService $auditService, MedicineService $medicineService)
    {
        $this->auditService = $auditService;
        $this->medicineService = $medicineService;
    }

    /**
     * Create a new prescription
     */
    public function createPrescription(
        int $examinationId,
        int $doctorId,
        array $items,
        ?string $notes = null
    ): Prescription {
        $prescription = Prescription::create([
            'examination_id' => $examinationId,
            'doctor_id' => $doctorId,
            'status' => 'pending',
            'notes' => $notes,
        ]);

        $this->addPrescriptionItems($prescription, $items);

        $this->auditService->log(
            $prescription,
            'created',
            null,
            ['status' => 'pending', 'items_count' => count($items)]
        );

        return $prescription;
    }

    /**
     * Update prescription items (before served)
     */
    public function updatePrescription(Prescription $prescription, array $items, ?string $notes = null): Prescription
    {
        if (!$prescription->canBeModified()) {
            throw new \Exception('This prescription cannot be modified.');
        }

        $oldValues = [
            'items_count' => $prescription->items->count(),
            'notes' => $prescription->notes,
        ];

        // Remove existing items
        $prescription->items()->delete();

        // Add new items
        $this->addPrescriptionItems($prescription, $items);

        if ($notes !== null) {
            $prescription->update(['notes' => $notes]);
        }

        $this->auditService->log(
            $prescription,
            'updated',
            $oldValues,
            ['items_count' => count($items), 'notes' => $notes]
        );

        return $prescription;
    }

    /**
     * Add items to a prescription
     */
    private function addPrescriptionItems(Prescription $prescription, array $items): void
    {
        $prescriptionDate = $prescription->examination->examination_date ?? now();

        foreach ($items as $item) {
            $price = $this->medicineService->getCurrentPrice($item['medicine_id'], $prescriptionDate);

            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                'medicine_id' => $item['medicine_id'],
                'medicine_name' => $item['medicine_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $price ?? 0,
                'total_price' => ($price ?? 0) * $item['quantity'],
                'instructions' => $item['instructions'] ?? null,
            ]);
        }
    }

    /**
     * Change prescription status to served
     */
    public function servePrescription(Prescription $prescription, int $pharmacistId): Prescription
    {
        $oldValues = $this->getModelChanges($prescription);

        $prescription->update([
            'status' => 'served',
            'pharmacist_id' => $pharmacistId,
            'served_at' => now(),
        ]);

        $this->auditService->log(
            $prescription,
            'updated',
            $oldValues,
            $this->getModelChanges($prescription)
        );

        return $prescription;
    }

    /**
     * Get model attributes for audit logging
     */
    private function getModelChanges(Prescription $prescription): array
    {
        return $prescription->attributesToArray();
    }
}
