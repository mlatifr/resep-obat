<?php

namespace App\Console\Commands;

use App\Services\MedicineService;
use Illuminate\Console\Command;

class AuthenticateMedicineAPI extends Command
{
    protected $signature = 'medicine-api:auth {email} {password}';

    protected $description = 'Authenticate with the external medicine API';

    public function handle(MedicineService $medicineService)
    {
        $email = $this->argument('email');
        $password = $this->argument('password');

        $this->info('Authenticating with medicine API...');

        if ($medicineService->authenticate($email, $password)) {
            $this->info('✓ Successfully authenticated with medicine API!');
            $this->line('Access token has been cached and will be used for subsequent API calls.');

            return 0;
        }

        $this->error('✗ Failed to authenticate with medicine API. Please check your credentials.');

        return 1;
    }
}
