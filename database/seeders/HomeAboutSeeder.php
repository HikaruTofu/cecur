<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeAbout;
use Illuminate\Support\Facades\DB;

class HomeAboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Delete all existing records
        DB::table('home_abouts')->truncate();

        // Insert V2 structured content
        $sections = [
            [
                'title' => 'Our Vision',
                'short_desc' => 'Vision Statement',
                'long_desc' => 'A leading global research center towards urban resilience.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Our Mission',
                'short_desc' => 'Mission Statement',
                'long_desc' => '<ul class="list-unstyled">
                    <li class="mb-3"><strong>Research on global challenges</strong> and urban resilience focusing on gender equality and inclusivity</li>
                    <li class="mb-3"><strong>Cooperate and collaborate</strong> with the global network on promoting local initiatives and best practices</li>
                    <li class="mb-3"><strong>Enhance cities\' capacity</strong> and civic participation to respond to pressing urban challenges</li>
                    <li class="mb-3"><strong>Advocate better policies</strong> on pressing urban issues in the region</li>
                    <li class="mb-3"><strong>Promote urban resiliency</strong> through public space and nature-based solutions</li>
                </ul>',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Our Story',
                'short_desc' => 'About CECUR',
                'long_desc' => 'CECUR was established to address the growing challenges of climate change and urban development. We recognized the urgent need for research-based solutions that promote resilient and sustainable cities.

Our work focuses on the intersection of climate adaptation, urban planning, and community engagement. We believe that resilient cities are built through collaboration between researchers, policymakers, and local communities.

Through our research initiatives, partnerships, and advocacy work, we strive to create cities that can withstand and adapt to the challenges of climate change while ensuring equity and inclusivity for all residents.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($sections as $section) {
            HomeAbout::create($section);
        }

        $this->command->info('V2 HomeAbout content seeded successfully!');
        $this->command->info('Created ' . count($sections) . ' content sections: Vision, Mission, and Story.');
    }
}
