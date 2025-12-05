<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Multipic;
use Illuminate\Support\Facades\File;

class CleanupBrokenPartners extends Command
{
    protected $signature = 'partners:cleanup';
    protected $description = 'Remove partner records with missing image files';

    public function handle()
    {
        $this->info('Scanning for partners with broken images...');
        
        $deleted = 0;
        $partners = Multipic::all();
        
        foreach ($partners as $partner) {
            $imagePath = public_path($partner->image);
            
            if (!File::exists($imagePath)) {
                $this->warn("Deleting ID {$partner->id}: {$partner->image} (file not found)");
                $partner->delete();
                $deleted++;
            }
        }
        
        $this->info("Cleanup complete! Deleted {$deleted} partner(s) with missing files.");
        $this->info("Remaining partners: " . Multipic::count());
        
        return 0;
    }
}
