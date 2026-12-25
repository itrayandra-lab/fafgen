<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Affiliate\Affiliate;

class DebugDistributors extends Command
{
    protected $signature = 'debug:distributors';
    protected $description = 'Debug distributor data';

    public function handle()
    {
        $this->info('=== ALL DISTRIBUTORS ===');
        
        $all = Affiliate::where('tier', 'distributor')->with('user')->get();
        
        foreach ($all as $dist) {
            $this->line("ID: {$dist->id}");
            $this->line("Name: {$dist->user->name}");
            $this->line("Channel: " . ($dist->channel ?? 'NULL'));
            $this->line("User ID: {$dist->user_id}");
            $this->line("---");
        }
        
        $this->info("\n=== FILTER: INTERNAL ===");
        $internal = Affiliate::where('tier', 'distributor')
            ->where('channel', 'internal')
            ->with('user')
            ->get();
            
        $this->info("Count: " . $internal->count());
        foreach ($internal as $dist) {
            $this->line("Name: {$dist->user->name}");
            $this->line("Channel: {$dist->channel}");
        }
        
        $this->info("\n=== FILTER: EXTERNAL ===");
        $external = Affiliate::where('tier', 'distributor')
            ->where('channel', 'external')
            ->with('user')
            ->get();
            
        $this->info("Count: " . $external->count());
        foreach ($external as $dist) {
            $this->line("Name: {$dist->user->name}");
            $this->line("Channel: {$dist->channel}");
        }
        
        return 0;
    }
}
