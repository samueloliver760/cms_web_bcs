<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeactivateExpiredCompetitions extends Command
{
    protected $signature = 'competition:deactivate-expired';

    protected $description = 'Deactivate competitions that have ended';

    public function handle()
    {
        $today = now()->toDateString();

        $change_status = DB::table('competitions')
            ->where('is_active', true)
            ->whereDate('competition_end', '<', $today)
            ->update([
                'is_active' => false,
                'is_finished' => true,
                'updated_at' => now(),
            ]);

        $this->info("Deactived {$change_status} expired competitions.");
        return Command::SUCCESS;
    }
}
