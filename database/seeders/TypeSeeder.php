<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = [
            [
                'name' => 'تقييم المحاور'
            ],
            [
                'name' => 'تقييم المجموعات'
            ],
            [
                'name' => 'تقييم المجموعات مع إظهار العناصر الداخلية'
            ],
            [
                'name' => 'تقييم الأعلى والأقل'
            ]
        ];

        foreach ($types as $type) {
            Type::create($type);
        }
    }
}
