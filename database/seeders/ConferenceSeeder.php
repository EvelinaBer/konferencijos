<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Seeder;

class ConferenceSeeder extends Seeder
{
    /**
     * Seed the conferences table with sample data.
     */
    public function run(): void
    {
        $conferences = [
            [
                'title' => 'Laravel Vilnius 2027',
                'description' => 'Konferencija apie Laravel karkaso naujoves ir geriausias praktikas.',
                'date' => '2027-03-15',
                'address' => 'Saulėtekio al. 11, Vilnius',
            ],
            [
                'title' => 'Dirbtinis intelektas versle',
                'description' => 'Pranešimai apie DI taikymą Lietuvos įmonėse.',
                'date' => '2027-04-22',
                'address' => 'Konstitucijos pr. 20, Vilnius',
            ],
            [
                'title' => 'Kibernetinis saugumas',
                'description' => 'Praktiniai seminarai apie sistemų apsaugą.',
                'date' => '2027-05-10',
                'address' => 'K. Donelaičio g. 73, Kaunas',
            ],
        ];

        foreach ($conferences as $conference) {
            Conference::create($conference);
        }
    }
}