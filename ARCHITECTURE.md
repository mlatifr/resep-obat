# 📐 Architecture & Design Patterns Documentation

## Project Architecture Overview

```
Resep Obat - Medication Prescribing Application
│
├── 🎯 Entry Point
│   └── public/index.php → bootstrap/app.php
│
├── 🌐 Routing Layer
│   ├── routes/web.php (Main web routes)
│   ├── routes/auth.php (Authentication routes)
│   └── routes/console.php (Artisan commands)
│
├── 🔐 Middleware Layer
│   ├── EnsureUserIsDoctor (Role-based access)
│   ├── EnsureUserIsPharmacist (Role-based access)
│   └── Laravel Built-in (Auth, CSRF, etc.)
│
├── 📱 Controller Layer (HTTP Request Handling)
│   ├── DoctorController (Examination & Prescription)
│   ├── PharmacistController (Payment & Serving)
│   ├── PatientController (Patient Management)
│   ├── MedicineController (API Integration)
│   └── ProfileController (User Profile)
│
├── ✅ Request Validation Layer
│   ├── StoreExaminationRequest
│   ├── StorePrescriptionRequest
│   ├── StorePaymentRequest
│   ├── StorePatientRequest
│   └── ProfileUpdateRequest
│
├── 💼 Business Logic Layer (Services)
│   ├── ExaminationService (Create/Update examinations)
│   ├── PrescriptionService (Create/Update prescriptions)
│   ├── PaymentService (Process payments)
│   ├── AuditService (Log all changes)
│   └── MedicineService (API integration & caching)
│
├── 🏛️ Data Layer (Eloquent Models)
│   ├── User (Doctor/Pharmacist)
│   ├── Patient (Patient data)
│   ├── Examination (Medical records)
│   ├── VitalSigns (Vital measurements)
│   ├── Prescription (Medicine prescription)
│   ├── PrescriptionItem (Individual medicine)
│   ├── Payment (Payment records)
│   ├── AuditLog (Change tracking)
│   └── MedicineCache (Cached medicine data)
│
├── 🛡️ Authorization Layer (Policies)
│   ├── ExaminationPolicy (Who can view/edit exam)
│   └── PrescriptionPolicy (Who can view/edit prescription)
│
└── 🎨 Presentation Layer (Views)
    ├── layouts/app.blade.php (Master layout)
    ├── doctor/** (Doctor-specific views)
    ├── pharmacist/** (Pharmacist-specific views)
    ├── auth/** (Authentication views)
    ├── patients/** (Patient management)
    └── components/** (Reusable components)
```

## Design Patterns Implemented

### 1. **Repository Pattern**
**Purpose**: Abstract data access layer

**Implementation**:
```php
// Models act as repositories
$patient = Patient::find($id);
$examinations = Examination::where('doctor_id', $doctorId)->get();
```

**Benefits**:
- Centralizes data access logic
- Easy to test with mocks
- Simple to switch databases

---

### 2. **Service Layer Pattern**
**Purpose**: Encapsulate business logic

**Location**: `app/Services/`

**Examples**:
```php
// ExaminationService - handles exam creation & updates
public function createExamination($patientId, $doctorId, $data) { ... }

// PrescriptionService - handles prescription logic with medicine API
public function createPrescription($examinationId, $doctorId, $items) {
    foreach ($items as $item) {
        $price = $this->medicineService->getCurrentPrice($item['medicine_id']);
        // Create prescription item with auto-calculated price
    }
}
```

**Benefits**:
- Separates business logic from controllers
- Reusable across multiple controllers
- Easy to test independently
- Handles both single model and complex workflows

---

### 3. **Middleware Pattern**
**Purpose**: Request processing filters

**Examples**:
```php
// EnsureUserIsDoctor.php
public function handle(Request $request, Closure $next): Response
{
    if (auth()->check() && auth()->user()->isDoctor()) {
        return $next($request);
    }
    abort(403, 'Only doctors can access this resource.');
}
```

**Registration** in `bootstrap/app.php`:
```php
$middleware->alias([
    'ensure.doctor' => EnsureUserIsDoctor::class,
    'ensure.pharmacist' => EnsureUserIsPharmacist::class,
]);
```

**Usage** in routes:
```php
Route::middleware('ensure.doctor')->group(function () { ... });
```

---

### 4. **Policy Pattern**
**Purpose**: Fine-grained authorization

**Implementation**:
```php
// ExaminationPolicy.php
public function view(User $user, Examination $exam): bool
{
    return $user->id === $exam->doctor_id || $user->isPharmacist();
}

// In controller
$this->authorize('view', $examination); // Throws 403 if unauthorized
```

**Location**: `app/Policies/`

**Benefits**:
- Centralized authorization logic
- Easy to test permissions
- Readable in controllers

---

### 5. **Dependency Injection Pattern**
**Purpose**: Loose coupling between classes

**Implementation**:
```php
class DoctorController extends Controller
{
    private ExaminationService $examinationService;
    private PrescriptionService $prescriptionService;
    private MedicineService $medicineService;

    // Laravel automatically injects dependencies
    public function __construct(
        ExaminationService $examinationService,
        PrescriptionService $prescriptionService,
        MedicineService $medicineService
    ) {
        $this->examinationService = $examinationService;
        $this->prescriptionService = $prescriptionService;
        $this->medicineService = $medicineService;
    }
}
```

**Benefits**:
- Easy to mock for testing
- Automatic resolution via service container
- Flexible to swap implementations

---

### 6. **Factory Pattern**
**Purpose**: Create objects consistently

**Implementation**:
```php
// database/factories/UserFactory.php
public function definition(): array
{
    return [
        'name' => fake()->name(),
        'email' => fake()->unique()->safeEmail(),
        'password' => bcrypt('password'),
        'role' => collect(['doctor', 'pharmacist'])->random(),
    ];
}

// Usage in tests/seeders
User::factory()->count(10)->create();
```

---

### 7. **Observer Pattern** (Audit Logging)
**Purpose**: Track all data changes

**Implementation**:
```php
$this->auditService->log(
    $examination,
    'created',
    null,
    ['status' => 'draft', 'patient_id' => 123]
);

// Records stored in audit_logs table for accountability
```

---

### 8. **Strategy Pattern** (Payment Methods)
**Purpose**: Handle different payment processing strategies

**Implementation**:
```php
// PaymentService.php
$payment = Payment::create([
    'payment_method' => $paymentMethod, // 'cash', 'card', 'transfer'
    'status' => 'pending',
]);

// Different processing based on method (extensible to actual payment gateways)
public function completePayment(Payment $payment)
{
    // Can be extended per payment method
    match ($payment->payment_method) {
        'card' => $this->processCardPayment($payment),
        'transfer' => $this->processTransferPayment($payment),
        'cash' => $this->processCashPayment($payment),
    };
}
```

---

### 9. **Facade Pattern** (API Integration)
**Purpose**: Simplify complex API interactions

**Implementation**:
```php
// MedicineService uses HTTP Facade
$response = Http::withToken($token)
    ->get(self::API_BASE_URL . '/medicines');

// Caches result
Cache::put($cacheKey, $medicines, self::CACHE_DURATION);
```

---

## Code Structure & Standards

### PSR-12 Compliance
- ✅ 4-space indentation (not tabs)
- ✅ Single blank line between methods
- ✅ Type declarations on all parameters and returns
- ✅ Proper namespace organization
- ✅ Consistent naming conventions

### Naming Conventions
```php
// Classes (PascalCase)
class DoctorController { }
class ExaminationService { }

// Methods & properties (camelCase)
public function createExamination() { }
private $medicineService;

// Constants (CONSTANT_CASE)
private const API_BASE_URL = 'http://...';
private const CACHE_DURATION = 3600;

// Routes (kebab-case)
Route::get('/doctor/examinations/create', ...)->name('doctor.examinations.create');

// Database tables (snake_case, plural)
Schema::create('prescriptions', ...);

// Columns (snake_case)
$table->unsignedBigInteger('doctor_id');
```

---

## Database Design

### ER Diagram
```
users (doctors/pharmacists)
  ├─ one-to-many ──> examinations
  ├─ one-to-many ──> prescriptions (as doctor)
  ├─ one-to-many ──> payments (as pharmacist)
  └─ one-to-many ──> audit_logs

patients
  └─ one-to-many ──> examinations
                       ├─ one-to-one ──> vital_signs
                       └─ one-to-one ──> prescriptions
                                           └─ one-to-many ──> prescription_items
                                                               ├─ medicine_id (external)
                                                               └─ unit_price

payments
  └─ many-to-one ──> prescriptions
  └─ many-to-one ──> users (pharmacist)
```

### Key Relationships
1. **Examination → Prescription**: One-to-one (one exam = one prescription max)
2. **Prescription → PrescriptionItems**: One-to-many (one prescription = many medicines)
3. **Prescription → Payment**: One-to-one (one prescription = one payment)
4. **User → Audit Logs**: One-to-many (track user actions)

### Cascade Rules
- Delete exam → Delete prescription → Delete payment
- Soft deletes preserve data for audit trails

---

## API Integration Architecture

### External API Flow
```
Doctor creates prescription
    ↓
MedicineController::index()
    ↓
MedicineService::getMedicines()
    ├─ Check cache
    ├─ If empty, authenticate & fetch from API
    ├─ Cache for 1 hour
    └─ Return medicine list
    ↓
Doctor selects medicine
    ↓
MedicineService::getCurrentPrice($medicineId, $date)
    ├─ Get all prices for medicine
    ├─ Match price to examination date
    └─ Return unit price
    ↓
PrescriptionService::addPrescriptionItems()
    ├─ Calculate total_price = unit_price × quantity
    └─ Save to database
```

### Caching Strategy
- **Cache Driver**: Database (configurable in `.env`)
- **Duration**: 3600 seconds (1 hour)
- **Cache Keys**: `medicines_list`, `medicine_prices_{id}`
- **Validation**: Tokens auto-refresh on expiry

---

## Testing Strategy

### Unit Tests Examples
```php
class ExaminationServiceTest extends TestCase
{
    public function test_create_examination_with_vital_signs() { ... }
    public function test_cannot_update_completed_exam() { ... }
}

class PrescriptionPolicyTest extends TestCase  
{
    public function test_doctor_can_update_pending_prescription() { ... }
    public function test_doctor_cannot_update_served_prescription() { ... }
}
```

### Feature Tests Examples
```php
class DoctorWorkflowTest extends TestCase
{
    public function test_doctor_can_create_and_prescribe() { ... }
    public function test_pharmacist_can_process_payment() { ... }
}
```

---

## Security Measures

### Input Validation
- **Backend validation** on all form requests
- **Type checking** at database level
- **File upload restrictions** (PDF, JPG, PNG only)
- **Size limits** (5MB max for files)

### Authentication & Authorization
- **Password hashing**: Bcrypt with ROUNDS=12
- **Session management**: Database-backed sessions
- **CSRF tokens**: On all POST/PATCH/DELETE forms
- **Role-based access**: Doctor/Pharmacist middleware

### Data Protection
- **Soft deletes**: Never permanently delete data
- **Audit logging**: Every change recorded with user/IP
- **Prepared statements**: All SQL queries via Eloquent ORM
- **Encryption**: Sensitive config cached

---

## Performance Optimization

### Database Queries
- **N+1 prevention**: Using `with()` for eager loading
- **Indexes**: On foreign keys and frequently queried fields
- **Soft deletes**: Scoped to active records by default

### Caching
- **Query caching**: Medicine data cached for 1 hour
- **Route caching**: `php artisan route:cache`
- **Config caching**: `php artisan config:cache`
- **View caching**: `php artisan view:cache`

### Frontend Assets
- **Minification**: CSS/JS minified in production
- **Lazy loading**: Images loaded on demand
- **Tailwind CSS**: Pruned to only used classes

---

## Extensibility Points

### Easy to Add Features
1. **New payment method**: Add to PaymentService switch statement
2. **New user role**: Add method to User model + middleware
3. **New report**: Create new controller + views
4. **External system integration**: Create new service class

### Example: Adding Admin Role
```php
// 1. Add to User model
public function isAdmin(): bool {
    return $this->role === self::ROLE_ADMIN;
}

// 2. Create middleware
class EnsureUserIsAdmin { ... }

// 3. Register in bootstrap/app.php
$middleware->alias(['ensure.admin' => EnsureUserIsAdmin::class]);

// 4. Create routes
Route::middleware('ensure.admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
});
```

---

## Production Deployment Checklist

- [ ] Environment set to `production`
- [ ] APP_DEBUG set to `false`
- [ ] All dependencies installed with `--no-dev`
- [ ] Database migrations run with `--force`
- [ ] Static assets compiled and cached
- [ ] File storage linked: `php artisan storage:link`
- [ ] Cache cleared: `php artisan cache:clear`
- [ ] Timezone set correctly in config
- [ ] HTTPS enforced
- [ ] Database backups scheduled
- [ ] Logs monitored and rotated
- [ ] Error reporting configured (Sentry/etc)

---

**Document Version**: 1.0  
**Last Updated**: April 14, 2026  
**Maintainer**: Development Team
