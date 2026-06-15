<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;

class CleanDuplicatePermissions extends Command
{
    protected $signature = 'permission:clean-duplicates';
    protected $description = 'Remove duplicate permissions';

    public function handle()
    {
        $this->info('Cleaning duplicate permissions...');

        $duplicates = Permission::select('name', 'guard_name')
            ->groupBy('name', 'guard_name')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {

            $records = Permission::where('name', $dup->name)
                ->where('guard_name', $dup->guard_name)
                ->orderBy('id')
                ->get();

            // first record ko rakhna hai
            $keep = $records->shift();

            foreach ($records as $extra) {
                $extra->delete();
            }

            $this->info("Cleaned: {$dup->name} ({$dup->guard_name})");
        }

        $this->info('✅ Done! Duplicates removed.');
    }
}