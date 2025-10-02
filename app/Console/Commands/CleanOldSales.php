<?php

namespace App\Console\Commands;

use App\Models\Sale;
use Illuminate\Console\Command;

class CleanOldSales extends Command
{
    protected $signature = 'sales:clean-old';
    protected $description = 'Delete sales records older than 1 month';

    public function handle()
    {
        $deletedCount = Sale::where('created_at', '<', now()->subMonth())->delete();
        
        $this->info("Deleted {$deletedCount} old sales records.");
        
        return 0;
    }
}