<?php

namespace Database\Seeders;

use App\Models\Symbol;
use Illuminate\Database\Seeder;

class SymbolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $symbols = [
            [
                'symbol' => 'E' ,
                'description' => 'يفضلون التركيز على العالم الخارجي من أشخاص وأشياء ويشحنون طاقتهم عبر التفاعل مع الناس'
            ],
            [
                'symbol' => 'S' ,
                'description' => 'يفضلون تلقي المعلومات التي تأتي كحقائق ملموسة والاهتمام بتفاصيل المكان الحالي واللحظة الحاضرة'
            ],
            [
                'symbol' => 'T' ,
                'description' => 'يميلون لاتخاذ القرار بناء على المنطق والتحليل الموضوعي للسبب والنتيجة'
            ],
            [
                'symbol' => 'J' ,
                'description' => 'يفضلون التعامل مع الحياة اليومية بطريقة منظمة ومخطط لها ويميلون إلى الحسم والإغلاق'
            ],
            [
                'symbol' => 'I' ,
                'description' => 'يفضلون التركيز على العالم الداخلي من افكار وانطباعات ويشحنون طاقتهم عبر الخلوة والتأمل الداخلي '
            ],
            [
                'symbol' => 'N' ,
                'description' => 'يفضلون تلقي المعلومات التي تخص الصورة الكبيرة والنمط السائد ويركزون على الاحتمالات المستقبلية'
            ],
            [
                'symbol' => 'F' ,
                'description' => 'يميلون لاتخاذ القرار بناء على قيمهم الشخصية وتقييمهم لآثاره على الأشخاص من حولهم '
            ],
            [
                'symbol' => 'P' ,
                'description' => 'يفضلون التعامل مع الحياة اليومية بمرونة وعفوية وإبقاء خياراتهم مفتوحة'
            ],
            [
                'symbol' => 'C'
            ],
            [
                'symbol' => 'D'
            ],
            [
                'symbol' => 'A'
            ],
            [
                'symbol' => 'R'
            ],
        ];
        foreach ($symbols as $symbol) {
            Symbol::create($symbol);
        }
    }
}
