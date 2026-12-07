<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class EdyTechDemoTeamSeeder extends Seeder
{
    /**
     * Adds clearly fictional demo profiles for website layout review.
     * Replace these with approved staff details before the site goes live.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'Daniel Mensah',
                'position' => 'Lead Microsoldering Technician',
                'experience' => 'Demo profile · 8 years (example only)',
                'bio' => 'Sample profile for the website preview. This example role focuses on motherboard diagnostics, component-level repairs and advanced smartphone troubleshooting. Replace this biography with Daniel’s verified details or the actual team member’s information before launch.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Michael Owusu',
                'position' => 'Phone Repair Technician',
                'experience' => 'Demo profile · 4 years (example only)',
                'bio' => 'Sample profile for the website preview. This example role covers smartphone diagnostics, screen and battery replacement, charging faults and software troubleshooting. Replace this biography with verified staff information before publishing the live website.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Grace Asante',
                'position' => 'Training & Student Support Coordinator',
                'experience' => 'Demo profile · 3 years (example only)',
                'bio' => 'Sample profile for the website preview. This example role supports microsoldering students, practical training coordination and learner guidance. Replace this biography with the real team member’s approved details before launch.',
                'sort_order' => 3,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(
                ['name' => $member['name']],
                array_merge($member, [
                    'photo' => null,
                    'is_published' => true,
                ])
            );
        }
    }
}
