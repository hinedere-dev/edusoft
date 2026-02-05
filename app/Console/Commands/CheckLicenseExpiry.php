<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckLicenseExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'license:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks for expired licenses and updates their status.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredCount = \App\Models\User::where('license_expires_at', '<', now())
            ->where('license_status', '!=', 'expired')
            ->update(['license_status' => 'expired']);

        $this->info("Found and updated {$expiredCount} expired licenses.");
    }
}
