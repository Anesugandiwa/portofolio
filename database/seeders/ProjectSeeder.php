<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Seed the portfolio projects.
     */
    public function run(): void
    {
        $projects = [
            [
                'name_of_project' => 'Smile Save (ZB Bank)',
                'description' => 'A savings platform built for ZB Bank that allows SACCOs (savings and credit cooperatives) to make and manage their member contributions digitally.',
                'technologies_used' => null,
            ],
            [
                'name_of_project' => 'Prodairy Data Management System',
                'description' => 'A data management system built for Prodairy to capture, organise and manage the company\'s operational data in one central place.',
                'technologies_used' => null,
            ],
            [
                'name_of_project' => 'Prodairy Cash Position',
                'description' => 'A cash position platform for Prodairy that integrates all of the company\'s bank accounts into one place, so they can check balances and view bank statements without logging in to each bank separately.',
                'technologies_used' => null,
            ],
            [
                'name_of_project' => 'Smile Learn',
                'description' => 'An online learning platform where individuals can take courses and tutors can upload their own content. Tutors earn points as more learners enrol in their courses, and can redeem those points as cash at any ZB Bank branch.',
                'technologies_used' => null,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['name_of_project' => $project['name_of_project']],
                $project
            );
        }
    }
}
