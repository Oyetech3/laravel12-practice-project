<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        
        $countries = [
            [
                "name" => "Nigeria",
                "code" => "NG"
            ],
            [
                "name" => "Cote d'ivoire",
                "code" => "CIV"
            ],
            [
                "name" => "Saudi Arabia",
                "code" => "SA"
            ],
            [
                "name" => "Ghana",
                "code" => "GN"
            ],
            [
                "name" => "United Arab Emirate",
                "code" => "UAE"
            ],
            [
                "name" => "United Kingdom",
                "code" => "UK"
            ],
            [
                "name" => "United Statef of America",
                "code" => "USA"
            ],
            [
                "name" => "Quwait",
                "code" => "QW"
            ],
            [
                "name" => "Argentina",
                "code" => "ARG"
            ]
        ];

        DB::table('countries')->insert($countries);
    }
}
