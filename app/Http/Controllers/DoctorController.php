<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExaminationRequest;
use App\Http\Requests\StorePrescriptionRequest;
use App\Models\Examination;
use App\Models\Patient;
use App\Models\Prescription;
use App\Services\ExaminationService;
use App\Services\MedicineService;
use App\Services\PrescriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    private ExaminationService $examinationService;
    private PrescriptionService $prescriptionService;
    private MedicineService $medicineService;

    public function __construct(
        ExaminationService $examinationService,
        PrescriptionService $prescriptionService,
        MedicineService $medicineService
    ) {
        $this->examinationService = $examinationService;
        $this->prescriptionService = $prescriptionService;
        $this->medicineService = $medicineService;
    }

    /**
     * Doctor dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $examinations = Examination::where('doctor_id', $user->id)
            ->with('patient', 'prescription')
            ->latest()
            ->paginate(10);

        $pendingPrescriptions = Prescription::where('doctor_id', $user->id)
            ->where('status', 'pending')
            ->count();

        return view('doctor.dashboard', compact('examinations', 'pendingPrescriptions'));
    }

    /**
     * Show list of patients
     */
    public function patientsIndex()
    {
        $patients = Patient::paginate(15);
        return view('doctor.patients.index', compact('patients'));
    }

    /**
     * Show create examination form
     */
    public function createExamination()
    {
        $patients = Patient::all();
        return view('doctor.examinations.create', compact('patients'));
    }

    /**
     * Store a new examination
     */
    public function storeExamination(StoreExaminationRequest $request)
    {
        $vitalSigns = $request->only([
            'height', 'weight', 'systole', 'diastole',
            'heart_rate', 'respiration_rate', 'temperature', 'blood_type'
        ]);

        $file = $request->file('file');

        $examination = $this->examinationService->createExamination(
            $request->patient_id,
            Auth::id(),
            $request->only('examination_date', 'findings'),
            array_filter($vitalSigns),
            $file
        );

        return redirect()->route('doctor.examinations.show', $examination)
            ->with('success', 'Pemeriksaan berhasil dibuat.');
    }

    /**
     * Show examination details
     */
    public function showExamination(Examination $examination)
    {
        // $this->authorize('view', $examination);

        return view('doctor.examinations.show', compact('examination'));
    }

    /**
     * Show edit examination form
     */
    public function editExamination(Examination $examination)
    {
        $this->authorize('update', $examination);

        return view('doctor.examinations.edit', compact('examination'));
    }

    /**
     * Update an examination
     */
    public function updateExamination(StoreExaminationRequest $request, Examination $examination)
    {
        $this->authorize('update', $examination);

        $vitalSigns = $request->only([
            'height', 'weight', 'systole', 'diastole',
            'heart_rate', 'respiration_rate', 'temperature', 'blood_type'
        ]);

        $this->examinationService->updateExamination(
            $examination,
            $request->only('examination_date', 'findings'),
            array_filter($vitalSigns)
        );

        return redirect()->route('doctor.examinations.show', $examination)
            ->with('success', 'Pemeriksaan berhasil diperbarui.');
    }

    /**
     * Redirect to create prescription with medicine list
     */
    public function selectMedicines(Examination $examination)
    {
        $this->authorize('view', $examination);

        return redirect()->route('doctor.prescriptions.create', $examination);
    }

    /**
     * Show create prescription form
     */
    public function createPrescription(Examination $examination)
    {
        $this->authorize('view', $examination);

        $medicines = $this->medicineService->getMedicines();

        return view('doctor.prescriptions.create', compact('examination', 'medicines'));
    }

    /**
     * Store a new prescription
     */
    public function storePrescription(StorePrescriptionRequest $request)
    {
        $prescription = $this->prescriptionService->createPrescription(
            $request->examination_id,
            Auth::id(),
            $request->items,
            $request->notes
        );

        return redirect()->route('doctor.prescriptions.show', $prescription)
            ->with('success', 'Resep berhasil dibuat.');
    }

    /**
     * Show prescription details
     */
    public function showPrescription(Prescription $prescription)
    {
        $this->authorize('view', $prescription);

        return view('doctor.prescriptions.show', compact('prescription'));
    }

    /**
     * Show edit prescription form
     */
    public function editPrescription(Prescription $prescription)
    {
        $this->authorize('update', $prescription);

        if (!$prescription->canBeModified()) {
            return back()->with('error', 'Resep ini sudah tidak bisa diubah.');
        }

        $medicines = $this->medicineService->getMedicines();

        return view('doctor.prescriptions.edit', compact('prescription', 'medicines'));
    }

    /**
     * Update a prescription
     */
    public function updatePrescription(StorePrescriptionRequest $request, Prescription $prescription)
    {
        \Log::info('DoctorController::updatePrescription called', [
            'prescription_id' => $prescription->id,
            'request_items' => $request->items,
            'notes' => $request->notes,
        ]);

        $this->authorize('update', $prescription);

        if (!$prescription->canBeModified()) {
            return back()->with('error', 'Resep ini sudah tidak bisa diubah.');
        }

        $this->prescriptionService->updatePrescription(
            $prescription,
            $request->items,
            $request->notes
        );

        $redirectUrl = route('doctor.prescriptions.show', ['prescription' => $prescription->id]);
        \Log::info('DoctorController::updatePrescription redirecting', [
            'redirect_url' => $redirectUrl,
        ]);

        return redirect($redirectUrl)
            ->with('success', 'Resep berhasil diperbarui.');
    }
}
