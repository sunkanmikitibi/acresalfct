<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Gallery::factory(8)->published()->create([
            'title' => 'Project Coordinator FCT ACReSAL, Mrs Caroline Opara briefing the Hon. Minister of State FCT',
        ])->each(function ($gallery, $index) {
            $titles = [
                'Assessment visit by FCT ACReSAL Project Management Unit (PMU)',
                'Engagement with Buga Rural Community towards reforestation & degraded forest reserves',
                'FCT ACReSAL Team Site visit to proposed intervention sites at Pandagi-Abaji',
                'FCT ACReSAL Team engage Pukafa and Wako Communities',
                'FCT ACReSAL Teams Up with Abaji Area Council to Engage Nuku Community',
                'Project Implementation Unit (PIU) Inauguration',
                'FCT ACReSAL Inaugurates Site Implementation Committees for Community Participation',
                'World Bank-Supported ACReSAL Project Gains Traction',
            ];

            if ($index < count($titles)) {
                $gallery->update(['title' => $titles[$index]]);
            }
        });
    }
}
