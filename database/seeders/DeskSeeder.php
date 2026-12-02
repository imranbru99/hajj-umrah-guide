<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\RiteStep::query()->updateOrCreate(
            ['rite_name' => 'Rite 1'],
            [
                'rite_name' => 'Rite 1',
                'journey' => 'umrah',
                'rite_day' => 'Day of the rite 1',
                'done_on' => '2026-12-02',
                'completed' => true,
                'group_name' => 'Group 1',
                'coach_note' => 'Notes for group note on record 1.'
            ]
        );
        \App\Models\RiteStep::query()->updateOrCreate(
            ['rite_name' => 'Rite 2'],
            [
                'rite_name' => 'Rite 2',
                'journey' => 'hajj tamattu',
                'rite_day' => 'Day of the rite 2',
                'done_on' => '2026-12-03',
                'completed' => false,
                'group_name' => 'Group 2',
                'coach_note' => 'Notes for group note on record 2.'
            ]
        );
        \App\Models\RiteStep::query()->updateOrCreate(
            ['rite_name' => 'Rite 3'],
            [
                'rite_name' => 'Rite 3',
                'journey' => 'hajj qiran',
                'rite_day' => 'Day of the rite 3',
                'done_on' => '2026-12-04',
                'completed' => true,
                'group_name' => 'Group 3',
                'coach_note' => 'Notes for group note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Manasik Masjid',
                'reach' => 'desk1@hajj-umrah-guide.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Manasik Masjid',
                'reach' => 'desk2@hajj-umrah-guide.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Manasik Masjid',
                'reach' => 'desk3@hajj-umrah-guide.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
