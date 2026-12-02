<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\UtsavPlan::query()->updateOrCreate(
            ['festival_name' => 'Festival 1'],
            [
                'festival_name' => 'Festival 1',
                'falls_on' => '2026-12-02',
                'tithi_name' => 'Tithi 1',
                'temple_name' => 'Temple 1',
                'food_plan' => 'Food 1',
                'public' => true,
                'plan' => 'Notes for plan on record 1.'
            ]
        );
        \App\Models\UtsavPlan::query()->updateOrCreate(
            ['festival_name' => 'Festival 2'],
            [
                'festival_name' => 'Festival 2',
                'falls_on' => '2026-12-03',
                'tithi_name' => 'Tithi 2',
                'temple_name' => 'Temple 2',
                'food_plan' => 'Food 2',
                'public' => false,
                'plan' => 'Notes for plan on record 2.'
            ]
        );
        \App\Models\UtsavPlan::query()->updateOrCreate(
            ['festival_name' => 'Festival 3'],
            [
                'festival_name' => 'Festival 3',
                'falls_on' => '2026-12-04',
                'tithi_name' => 'Tithi 3',
                'temple_name' => 'Temple 3',
                'food_plan' => 'Food 3',
                'public' => true,
                'plan' => 'Notes for plan on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Utsavplan Temple',
                'reach' => 'desk1@hindu-festival-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Utsavplan Temple',
                'reach' => 'desk2@hindu-festival-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Utsavplan Temple',
                'reach' => 'desk3@hindu-festival-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
