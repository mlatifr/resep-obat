<?php

use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PharmacistController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        /** @var Authenticatable|User|null $user */
        $user = auth()->user();
        if ($user->isDoctor()) {
            return redirect()->route('doctor.dashboard');
        } elseif ($user->isPharmacist()) {
            return redirect()->route('pharmacist.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Patient routes (accessible to both doctors and pharmacists)
    Route::resource('patients', PatientController::class);

    // Medicine routes (require authentication)
    Route::middleware('auth')->prefix('api/medicines')->group(function () {
        Route::get('/', [MedicineController::class, 'index'])->name('medicines.index');
        Route::get('/{medicineId}/prices', [MedicineController::class, 'prices'])->name('medicines.prices');
    });

    // Doctor routes
    Route::middleware('ensure.doctor')->prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/', [DoctorController::class, 'dashboard'])->name('dashboard');
        Route::get('/patients', [DoctorController::class, 'patientsIndex'])->name('patients');

        // Examination routes
        Route::prefix('examinations')->name('examinations.')->group(function () {
            Route::get('/create', [DoctorController::class, 'createExamination'])->name('create');
            Route::post('/', [DoctorController::class, 'storeExamination'])->name('store');
            Route::get('/{examination}', [DoctorController::class, 'showExamination'])->name('show');
            Route::get('/{examination}/edit', [DoctorController::class, 'editExamination'])->name('edit');
            Route::patch('/{examination}', [DoctorController::class, 'updateExamination'])->name('update');
            Route::get('/{examination}/prescription', [DoctorController::class, 'selectMedicines'])->name('select-medicines');
        });

        // Prescription routes
        Route::prefix('prescriptions')->name('prescriptions.')->group(function () {
            Route::get('{examination}/create', [DoctorController::class, 'createPrescription'])->name('create');
            Route::post('/', [DoctorController::class, 'storePrescription'])->name('store');
            Route::get('/{prescription}', [DoctorController::class, 'showPrescription'])->name('show');
            Route::get('/{prescription}/edit', [DoctorController::class, 'editPrescription'])->name('edit');
            Route::patch('/{prescription}', [DoctorController::class, 'updatePrescription'])->name('update');
        });
    });

    // Pharmacist routes
    Route::middleware('ensure.pharmacist')->prefix('pharmacist')->name('pharmacist.')->group(function () {
        Route::get('/', [PharmacistController::class, 'dashboard'])->name('dashboard');

        // Prescription routes
        Route::prefix('prescriptions')->name('prescriptions.')->group(function () {
            Route::get('/', [PharmacistController::class, 'prescriptionsIndex'])->name('index');
            Route::get('/{prescription}', [PharmacistController::class, 'showPrescription'])->name('show');
            Route::post('/{prescription}/serve', [PharmacistController::class, 'servePrescription'])->name('serve');
        });

        // Payment routes
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [PharmacistController::class, 'paymentsIndex'])->name('index');
            Route::get('/{prescription}/create', [PharmacistController::class, 'createPayment'])->name('create');
            Route::post('/', [PharmacistController::class, 'storePayment'])->name('store');
            Route::get('/{payment}', [PharmacistController::class, 'showPayment'])->name('show');
            Route::post('/{payment}/complete', [PharmacistController::class, 'completePayment'])->name('complete');
            Route::get('/{payment}/receipt', [PharmacistController::class, 'downloadReceipt'])->name('receipt');
        });
    });
});

require __DIR__.'/auth.php';
