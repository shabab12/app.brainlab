<?php

namespace Database\Seeders;

use App\Models\Domain;
use Illuminate\Database\Seeder;

class DomainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $domains = [
            [
                'name' => 'ART',
                'description' => 'فنية'
            ],
            [
                'name' => 'INF',
                'description' => 'تأثيري'
            ],
            [
                'name' => 'IPR',
                'description' => 'اجتماعي'
            ],
            [
                'name' => 'HEL',
                'description' => 'مساعدة'
            ],
            [
                'name' => 'ADM',
                'description' => 'مكتبية'
            ],
            [
                'name' => 'ORG',
                'description' => 'إدارية'
            ],
            [
                'name' => 'MEN',
                'description' => 'ذهنية'
            ],
            [
                'name' => 'TEC',
                'description' => 'تقنية'
            ],
            [
                'name' => 'COM',
                'description' => 'تواصل'
            ],
            [
                'name' => 'A'
            ],
            [
                'name' => 'C'
            ],
            [
                'name' => 'R'
            ],
            [
                'name' => 'S'
            ],
            [
                'name' => 'E'
            ],

            [
                'name' => 'I'
            ],

        ];
        foreach ($domains as $domain) {
            Domain::create($domain);
        }
    }
}
