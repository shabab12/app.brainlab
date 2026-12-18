<?php

namespace Database\Seeders;

use App\Models\Symbol;
use App\Models\SymbolReport;
use Illuminate\Database\Seeder;

class SymbolReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $symbolReports = [
            [
                'symbol_name' => 'ENFJ',
            ],
            [
                'symbol_name' => 'ENFP',
            ],
            [
                'symbol_name' => 'ENTJ',
            ],
            [
                'symbol_name' => 'ENTP',
            ],
            [
                'symbol_name' => 'ESFJ',
            ],
            [
                'symbol_name' => 'ESFP',
            ],
            [
                'symbol_name' => 'ESTJ',
            ],
            [
                'symbol_name' => 'ESTP',
            ],
            [
                'symbol_name' => 'INFJ',
            ],
            [
                'symbol_name' => 'INFP',
            ],
            [
                'symbol_name' => 'INTJ',
            ],
            [
                'symbol_name' => 'INTP',
            ],
            [
                'symbol_name' => 'ISFJ',
            ],
            [
                'symbol_name' => 'ISFP',
            ],
            [
                'symbol_name' => 'ISTJ',
            ],
            [
                'symbol_name' => 'ISTP',
            ],

        ];

        foreach ($symbolReports as $symbolReport) {
            $symbolReportObject = SymbolReport::create($symbolReport);
            $characters = str_split($symbolReport['symbol_name']);
            foreach ($characters as $character) {
                $symbol = Symbol::where('symbol' ,$character)->first();
                $symbolReportObject->symbols()->attach($symbol);
            }
        }
    }
}
