<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'MRS. CAROLINE N. OPARA FCAI, FFAN',
                'role' => 'State Project Coordinator, ACReSAL FCT',
                'bio' => 'Leading the Agro-Climatic Resilience in Semi-Arid Landscapes (ACReSAL) project in the Federal Capital Territory, Mrs. Caroline Opara oversees the implementation of sustainable landscape management practices and integrated climate-resilient initiatives across the FCT.',
                'image_path' => 'team/1.jpg',
                'is_leadership' => true,
                'order' => 1,
            ],
            [
                'name' => 'Mr. Zakari Aliyu',
                'role' => 'Information / Communication Officer',
                'image_path' => 'team/placeholder.jpg',
                'is_leadership' => false,
                'order' => 2,
            ],
            [
                'name' => 'Munirat Malik',
                'role' => 'Project Accountant',
                'image_path' => 'team/placeholder.jpg',
                'is_leadership' => false,
                'order' => 3,
            ],
            [
                'name' => 'Jummai Muhammad',
                'role' => 'Assistant Project Accountant',
                'image_path' => 'team/placeholder.jpg',
                'is_leadership' => false,
                'order' => 4,
            ],
            [
                'name' => 'Auwal Muhammed Mubi',
                'role' => 'Procurement Officer',
                'image_path' => 'team/placeholder.jpg',
                'is_leadership' => false,
                'order' => 5,
            ],
            [
                'name' => 'Yakubu Usman Evuti',
                'role' => 'Assistant Procurement Officer',
                'image_path' => 'team/placeholder.jpg',
                'is_leadership' => false,
                'order' => 6,
            ],
            [
                'name' => 'Ifelola Olalekan Oluwasegun',
                'role' => 'Natural Resources Officer',
                'image_path' => 'team/placeholder.jpg',
                'is_leadership' => false,
                'order' => 7,
            ],
            [
                'name' => 'Moses Anunaso',
                'role' => 'Admin/HR',
                'image_path' => 'team/placeholder.jpg',
                'is_leadership' => false,
                'order' => 8,
            ],
        ];

        foreach ($members as $member) {
            \App\Models\TeamMember::create($member);
        }
    }
}
