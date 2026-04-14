<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Payment;
use App\Models\Prescription;
use App\Services\PaymentService;
use App\Services\PrescriptionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacistController extends Controller
{
    private PaymentService $paymentService;
    private PrescriptionService $prescriptionService;

    public function __construct(
        PaymentService $paymentService,
        PrescriptionService $prescriptionService
    ) {
        $this->paymentService = $paymentService;
        $this->prescriptionService = $prescriptionService;
    }

    /**
     * Pharmacist dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $pendingPrescriptions = Prescription::where('status', 'pending')
            ->with('examination.patient', 'doctor')
            ->latest()
            ->paginate(10);

        $completedPayments = Payment::where('pharmacist_id', $user->id)
            ->where('status', 'completed')
            ->count();

        return view('pharmacist.dashboard', compact('pendingPrescriptions', 'completedPayments'));
    }

    /**
     * View pending prescriptions
     */
    public function prescriptionsIndex()
    {
        $prescriptions = Prescription::where('status', 'pending')
            ->with('examination.patient', 'doctor', 'items')
            ->latest()
            ->paginate(15);

        return view('pharmacist.prescriptions.index', compact('prescriptions'));
    }

    /**
     * Show prescription details for payment
     */
    public function showPrescription(Prescription $prescription)
    {
        return view('pharmacist.prescriptions.show', compact('prescription'));
    }

    /**
     * Serve a prescription (mark as being processed)
     */
    public function servePrescription(Prescription $prescription)
    {
        $this->prescriptionService->servePrescription($prescription, Auth::id());

        return redirect()->route('pharmacist.prescriptions.show', $prescription)
            ->with('success', 'Resep sedang diproses.');
    }

    /**
     * Show create payment form
     */
    public function createPayment(Prescription $prescription)
    {
        return view('pharmacist.payments.create', compact('prescription'));
    }

    /**
     * Store a payment
     */
    public function storePayment(StorePaymentRequest $request)
    {
        $prescription = Prescription::findOrFail($request->prescription_id);

        $payment = $this->paymentService->createPayment(
            $prescription,
            Auth::id(),
            $request->payment_method,
            $request->notes
        );

        return redirect()->route('pharmacist.payments.show', $payment)
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    /**
     * Show payment details
     */
    public function showPayment(Payment $payment)
    {
        return view('pharmacist.payments.show', compact('payment'));
    }

    /**
     * Complete a payment
     */
    public function completePayment(Payment $payment)
    {
        $this->paymentService->completePayment($payment);

        return redirect()->route('pharmacist.payments.show', $payment)
            ->with('success', 'Pembayaran berhasil diselesaikan.');
    }

    /**
     * Generate and download receipt PDF
     */
    public function downloadReceipt(Payment $payment)
    {
        $data = [
            'payment' => $payment->load('prescription.examination.patient', 'prescription.items', 'pharmacist'),
            'companyName' => config('app.name'),
            'companyAddress' => 'Jln. Kesehatan No. 1',
            'companyPhone' => '(0274) 123-4567',
        ];

        $pdf = Pdf::loadView('pharmacist.receipts.pdf', $data);
        return $pdf->download('Receipt_' . $payment->receipt_number . '.pdf');
    }

    /**
     * View completed payments
     */
    public function paymentsIndex()
    {
        $user = Auth::user();
        $payments = Payment::where('pharmacist_id', $user->id)
            ->with('prescription.examination.patient', 'prescription.items')
            ->latest()
            ->paginate(15);

        return view('pharmacist.payments.index', compact('payments'));
    }
}
