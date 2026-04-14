<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Show list of patients
     */
    public function index()
    {
        $patients = Patient::paginate(15);
        return view('patients.index', compact('patients'));
    }

    /**
     * Show create patient form
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a new patient
     */
    public function store(StorePatientRequest $request)
    {
        $patient = Patient::create($request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Pasien berhasil ditambahkan.');
    }

    /**
     * Show patient details
     */
    public function show(Patient $patient)
    {
        $patient->load('examinations');
        return view('patients.show', compact('patient'));
    }

    /**
     * Show edit patient form
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Update patient information
     */
    public function update(StorePatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Data pasien berhasil diperbarui.');
    }
}
