<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Prescription;

class PaymentService
{
    private AuditService $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    /**
     * Create a payment for a prescription
     */
    public function createPayment(
        Prescription $prescription,
        int $pharmacistId,
        string $paymentMethod,
        ?string $notes = null
    ): Payment {
        $payment = Payment::create([
            'prescription_id' => $prescription->id,
            'pharmacist_id' => $pharmacistId,
            'total_amount' => $prescription->getTotalAmount(),
            'payment_method' => $paymentMethod,
            'status' => 'pending',
            'receipt_number' => Payment::generateReceiptNumber(),
            'notes' => $notes,
        ]);

        $this->auditService->log(
            $payment,
            'created',
            null,
            ['total_amount' => $payment->total_amount, 'payment_method' => $paymentMethod]
        );

        return $payment;
    }

    /**
     * Complete a payment
     */
    public function completePayment(Payment $payment): Payment
    {
        $oldValues = $this->getModelChanges($payment);

        $payment->update([
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        // Update prescription status to completed
        $payment->prescription->update(['status' => 'completed']);

        $this->auditService->log(
            $payment,
            'updated',
            $oldValues,
            $this->getModelChanges($payment)
        );

        return $payment;
    }

    /**
     * Get model attributes for audit logging
     */
    private function getModelChanges(Payment $payment): array
    {
        return $payment->attributesToArray();
    }
}
