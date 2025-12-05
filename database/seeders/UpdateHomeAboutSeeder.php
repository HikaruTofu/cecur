<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeAbout;
use Illuminate\Support\Facades\DB;

class UpdateHomeAboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Update Our Story content to match frontend exactly
        $story = HomeAbout::where('title', 'Our Story')->first();
        if ($story) {
            $story->long_desc = 'CECUR was established to address the growing challenges of climate change and urban development. We recognized the urgent need for research-based solutions that promote resilient and sustainable cities.

Our work focuses on the intersection of climate adaptation, urban planning, and community engagement. We believe that resilient cities are built through collaboration between researchers, policymakers, and local communities.

Through our research initiatives, partnerships, and advocacy work, we strive to create cities that can withstand and adapt to the challenges of climate change while ensuring equity and inclusivity for all residents.';
            $story->save();
            $this->command->info('Our Story content updated!');
        }

        // Verify Key Achievements are deleted
        $deleted = HomeAbout::whereIn('title', ['USD 825,000 Grant', 'Global Network', 'Community Impact'])->delete();
        if ($deleted > 0) {
            $this->command->info("Deleted {$deleted} Key Achievement records.");
        } else {
            $this->command->info('No Key Achievement records found (already deleted).');
        }

        $this->command->info('Update completed!');
        $this->command->info('Total records: ' . HomeAbout::count());
    }
}

