<?php

namespace App\Providers;

use App\Models\Examination;
use App\Models\Prescription;
use App\Policies\ExaminationPolicy;
use App\Policies\PrescriptionPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }

    /**
     * Register model policies
     */
    protected function registerPolicies(): void
    {
        Gate::policy(Examination::class, ExaminationPolicy::class);
        Gate::policy(Prescription::class, PrescriptionPolicy::class);
    }
}
