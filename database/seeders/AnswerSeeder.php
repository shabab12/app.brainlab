<?php

namespace Database\Seeders;

use App\Models\Answer;
use Illuminate\Database\Seeder;

class AnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $answers = [
            [
                'question_id' => 1,
                'weight' => 0,
                'answer' => 'في العادة أصل قبل الموعد المحدد',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 1,
                'weight' => 0,
                'answer' => 'في العادة أصل في اللحظات الأخيرة أو حتى بعد الموعد',
                'symbol_id' => 8,
            ],
            [
                'question_id' => 2,
                'weight' => 0,
                'answer' => 'تتفاعل مع الكثير من الناس، بما فيهم الغرباء',
                'symbol_id' => 1,
            ],
            [
                'question_id' => 2,
                'weight' => 0,
                'answer' => 'تتفاعل مع قلة من الناس، معظمهم ممن تعرفهم مسبقاً',
                'symbol_id' => 5,
            ],
            [
                'question_id' => 3,
                'weight' => 0,
                'answer' => 'تتحدث عن الأفكار والمفاهيم',
                'symbol_id' => 6,
            ],
            [
                'question_id' => '3',
                'weight' => 0,
                'answer' => 'تصف الأحداث والحقائق',
                'symbol_id' => '2',
            ],
            [
                'question_id' => '4',
                'weight' => 0,
                'answer' => 'المنطق والتبرير خلف هذا القرار',
                'symbol_id' => '3',
            ],
            [
                'question_id' => '4',
                'weight' => 0,
                'answer' => 'تأثير هذا القرار على حياة الآخرين',
                'symbol_id' => '7',
            ],
            [
                'question_id' => '5',
                'weight' => 0,
                'answer' => 'الكتابة (مثل الإيميل والواتساب)',
                'symbol_id' => '5',
            ],
            [
                'question_id' => '5',
                'weight' => 0,
                'answer' => 'التحدث (مثل الهاتف)',
                'symbol_id' => '1',
            ],
            [
                'question_id' => '6',
                'weight' => 0,
                'answer' => 'تخيل المستقبل',
                'symbol_id' => '6',
            ],
            [
                'question_id' => '6',
                'weight' => 0,
                'answer' => 'التركيز على الحاضر',
                'symbol_id' => '2',
            ],
            [
                'question_id' => '7',
                'weight' => 0,
                'answer' => 'أشعر بأنني متعب وأريد قضاء وقتٍ لوحدي',
                'symbol_id' => '5',
            ],
            [
                'question_id' => '7',
                'weight' => 0,
                'answer' => 'أشعر بالحماس والرغبة في أن أتحدث مع آخرين عن الحدث',
                'symbol_id' => '1',
            ],
            [
                'question_id' => '8',
                'weight' => 0,
                'answer' => 'في العادة أجهز الأوراق المطلوبة قبل الوقت المحدد',
                'symbol_id' => '4',
            ],
            [
                'question_id' => '8',
                'weight' => 0,
                'answer' => 'في العادة أجهز الأوراق المطلوبة في اللحظات الأخيرة',
                'symbol_id' => '8',
            ],
            [
                'question_id' => '9',
                'weight' => 0,
                'answer' => 'مناقشة الموضوع مع آخرين',
                'symbol_id' => '1',
            ],
            [
                'question_id' => '9',
                'weight' => 0,
                'answer' => 'دراسة الموضوع لوحدي',
                'symbol_id' => '5',
            ],
            [
                'question_id' => '10',
                'weight' => 0,
                'answer' => 'شخص يتوجه نحو الأفكار',
                'symbol_id' => '6',
            ],
            [
                'question_id' => '10',
                'weight' => 0,
                'answer' => 'شخص يتوجه نحو النتائج',
                'symbol_id' => '2',
            ],
            [
                'question_id' => '11',
                'weight' => 0,
                'answer' => 'شخص يستطيعون الفضفضة له بأي شيء',
                'symbol_id' => '7',
            ],
            [
                'question_id' => '11',
                'weight' => 0,
                'answer' => 'شخص يعطي الرأي المنطقي والعقلاني',
                'symbol_id' => '3',
            ],
            [
                'question_id' => '12',
                'weight' => 0,
                'answer' => 'طرق تطوير المنتج وتحسينه',
                'symbol_id' => '6',
            ],
            [
                'question_id' => '12',
                'weight' => 0,
                'answer' => 'تفاصيل العمل على هذا المنتج في الوقت الحالي',
                'symbol_id' => '2',
            ],
            [
                'question_id' => 13,
                'weight' => 0,
                'answer' => 'إنجازه بالطريقة التقليدية',
                'symbol_id' => 4,
            ],
            [
                'question_id' => '13',
                'weight' => 0,
                'answer' => 'إنجازه بطريقتك الخاصة',
                'symbol_id' => 8,
            ],
            [
                'question_id' => 14,
                'weight' => 0,
                'answer' => 'العمل بشكل مستمر على مهمة واحدة حتى يتم إتمامها',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 14,
                'weight' => 0,
                'answer' => 'العمل على تنفيذ عدة مهام في نفس الوقت',
                'symbol_id' => 8,
            ],
            [
                'question_id' => 15,
                'weight' => 0,
                'answer' => 'أبدأ بالعمل دون الكثير من التخطيط، وأسعى للتطوير لاحقاً',
                'symbol_id' => 8,
            ],
            [
                'question_id' => 15,
                'weight' => 0,
                'answer' => 'أقوم بالتخطيط لكل جزئية منه مسبقاً وأنفذه خطوة بخطوة',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 16,
                'weight' => 0,
                'answer' => 'أعطي انتباه للأمور التي تحدث في الوقت الحاليً',
                'symbol_id' => 2,
            ],
            [
                'question_id' => 16,
                'weight' => 0,
                'answer' => 'أعطي انتباه للأمور التي قد تحدث في المستقبل',
                'symbol_id' => 6,
            ],
            [
                'question_id' => 17,
                'weight' => 0,
                'answer' => 'الذكي والمتمكن علمياًً',
                'symbol_id' => 3,
            ],
            [
                'question_id' => 17,
                'weight' => 0,
                'answer' => 'المتفهم للطلاب والقريب منهم',
                'symbol_id' => 7,
            ],
            [
                'question_id' => 18,
                'weight' => 0,
                'answer' => 'اتحدث عن نفسي بقدر محدودًً',
                'symbol_id' => 5,
            ],
            [
                'question_id' => 18,
                'weight' => 0,
                'answer' => 'أتحدث عن كل شيء يخصني تقريباً',
                'symbol_id' => 1,
            ],
            [
                'question_id' => 19,
                'weight' => 0,
                'answer' => 'التوافق العاطفي والقدرة على التعبير عن المشاعر والاحتياجات بين الطرفينًً',
                'symbol_id' => 7,
            ],
            [
                'question_id' => 19,
                'weight' => 0,
                'answer' => 'التوافق العقلي والقدرة على المناقشة بصورة منطقية ومتزنةً',
            'symbol_id' => 3,
            ],
            [
                'question_id' => 20,
                'weight' => 0,
                'answer' => 'أفضل الحصول على شرح كامل لتفاصيلها والخطوات التي يجب علي إنجازها قبل البدء',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 20,
                'weight' => 0,
                'answer' => 'أفضل الحصول على شرح كامل لتفاصيلها والخطوات التي يجب علي إنجازها قبل البدء',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 21,
                'weight' => 0,
                'answer' => 'اتبع القواعد والطرق المجربة والمختبرة من قبل',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 21,
                'weight' => 0,
                'answer' => 'أحاول اتباع طرق جديدة غير معتادة',
                'symbol_id' => 8,
            ],
            [
                'question_id' => 22,
                'weight' => 0,
                'answer' => 'تكون منطقية حسب تحليلي الشخصي',
                'symbol_id' => 3,
            ],
            [
                'question_id' => 22,
                'weight' => 0,
                'answer' => 'تكون قادمة من مصدر موثوق',
                'symbol_id' => 7,
            ],
            [
                'question_id' => 23,
                'weight' => 0,
                'answer' => 'طرح العديد من الأفكار دون أن أفكر بها بشكل دقيق.',
                'symbol_id' => 1,
            ],
            [
                'question_id' => 23,
                'weight' => 0,
                'answer' => 'طرح القليل من الأفكار بعد أن أخضعها للتفكير والتمحيص.',
                'symbol_id' => 5,
            ],
            [
                'question_id' => 24,
                'weight' => 0,
                'answer' => 'منظم.',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 24,
                'weight' => 0,
                'answer' => 'مرن',
                'symbol_id' => 8,
            ],
            [
                'question_id' => 25,
                'weight' => 0,
                'answer' => 'التخطيط ووضع الخطوط العريضة',
                'symbol_id' => 6,
            ],
            [
                'question_id' => 25,
                'weight' => 0,
                'answer' => 'التنفيذ والوصول إلى نتائج',
                'symbol_id' => 2,
            ],
            [
                'question_id' => 26,
                'weight' => 0,
                'answer' => 'إذا كان الشخص بحاجة إلى دعم ومساندة',
                'symbol_id' => 7,
            ],
            [
                'question_id' => 26,
                'weight' => 0,
                'answer' => 'إذا كان الشخص يتحدث بكلام غير منطقي',
                'symbol_id' => 3,
            ],
            [
                'question_id' => 27,
                'weight' => 0,
                'answer' => 'التفاصيل أولاً',
                'symbol_id' => 2,
            ],
            [
                'question_id' => 27,
                'weight' => 0,
                'answer' => 'الصورة العامة أولاً',
                'symbol_id' => 6,
            ],
            [
                'question_id' => 28,
                'weight' => 0,
                'answer' => 'ابحث عن أشخاص آخرين أتحدث معهمً',
                'symbol_id' => 1,
            ],
            [
                'question_id' => 28,
                'weight' => 0,
                'answer' => 'ابحث عن مكان هادئ للاسترخاءً',
                'symbol_id' => 5,
            ],
            [
                'question_id' => 29,
                'weight' => 0,
                'answer' => 'واقعيين وعمليين',
                'symbol_id' => 2,
            ],
            [
                'question_id' => 29,
                'weight' => 0,
                'answer' => 'أصحاب رؤيةً',
                'symbol_id' => 6,
            ],
            [
                'question_id' => 30,
                'weight' => 0,
                'answer' => 'أتردد وأجد صعوبة في ذلك',
                'symbol_id' => 7,
            ],
            [
                'question_id' => 30,
                'weight' => 0,
                'answer' => 'أقوم بقطع العلاقة معه رغم أن ذلك قد يضايقنيً',
                'symbol_id' => 3,
            ],
            [
                'question_id' => 31,
                'weight' => 0,
                'answer' => 'أقوم بتوضيح خطئه بصراحة وبشكل مباشر، حتى وإن تسبب ذلك في جرح مشاعره',
                'symbol_id' => 3,
            ],
            [
                'question_id' => 31,
                'weight' => 0,
                'answer' => 'ألفت انتباهه للخطأ بشكل غير مباشر وبدون جرح مشاعره، وقد لا أقول شيئاً إذا كان ذلك سيضايقه',
                'symbol_id' => 7,
            ],
            [
                'question_id' => 32,
                'weight' => 0,
                'answer' => 'عندما أتحدث عن هذا الأمر مع الآخرين',
                'symbol_id' => 1,
            ],
            [
                'question_id' => 32,
                'weight' => 0,
                'answer' => 'عندما أفكر فيه في جو لا تشتيت فيه',
                'symbol_id' => 5,
            ],
            [
                'question_id' => 33,
                'weight' => 0,
                'answer' => 'أميل إلى ترك خياراتي مفتوحة',
                'symbol_id' => 8,
            ],
            [
                'question_id' => 33,
                'weight' => 0,
                'answer' => 'أميل إلى تحديد الخيار الأنسب والإلتزام به',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 34,
                'weight' => 0,
                'answer' => 'يقدم الأشخاص لبعضهم البعض',
                'symbol_id' => 1,
            ],
            [
                'question_id' => 34,
                'weight' => 0,
                'answer' => 'الشخص الذي يتم تقديمه للآخرين',
                'symbol_id' => 5,
            ],
            [
                'question_id' => 35,
                'weight' => 0,
                'answer' => 'الأفكار المجردة',
                'symbol_id' => 6,
            ],
            [
                'question_id' => 35,
                'weight' => 0,
                'answer' => 'الأفعال الملموسة',
                'symbol_id' => 2,
            ],
            [
                'question_id' => 36,
                'weight' => 0,
                'answer' => 'المفاهيم والآراء',
                'symbol_id' => 6,
            ],
            [
                'question_id' => 36,
                'weight' => 0,
                'answer' => 'الحقائق المثبتة',
                'symbol_id' => 2,
            ],
            [
                'question_id' => 37,
                'weight' => 0,
                'answer' => 'منظمة حيث يتم فيها تجهيز كل شيء مسبقاً',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 37,
                'weight' => 0,
                'answer' => 'عفوية حيث يشارك الجميع في ترتيبها كما يرغبون',
                'symbol_id' => 8,
            ],
            [
                'question_id' => 38,
                'weight' => 0,
                'answer' => 'طيب القلب ومتعاطف',
                'symbol_id' => 7,
            ],
            [
                'question_id' => 38,
                'weight' => 0,
                'answer' => 'عقلاني وأتعامل مع الأمور بدهاء',
                'symbol_id' => 3,
            ],
            [
                'question_id' => 39,
                'weight' => 0,
                'answer' => 'حينما أقضي الوقت لوحدي حيث أستطيع التركيز',
                'symbol_id' => 5,
            ],
            [
                'question_id' => 39,
                'weight' => 0,
                'answer' => 'حينما نقوم بمناقشة العمل بشكل جماعي',
                'symbol_id' => 1,
            ],
            [
                'question_id' => 40,
                'weight' => 0,
                'answer' => 'مع الآخرين',
                'symbol_id' => 1,
            ],
            [
                'question_id' => 40,
                'weight' => 0,
                'answer' => 'مع نفسك أو مع عائلتك الصغيرة',
                'symbol_id' => 5,
            ],
            [
                'question_id' => 41,
                'weight' => 0,
                'answer' => 'له موعد تسليم محدد',
                'symbol_id' => 4,
            ],
            [
                'question_id' => 41,
                'weight' => 0,
                'answer' => 'له موعد تسليم مفتوح',
                'symbol_id' => 8,
            ],
            [
                'question_id' => 42,
                'weight' => 0,
                'answer' => 'أعضاء الفريق على اتفاق ، ويعملون بتناغم',
                'symbol_id' => 3,
            ],
            [
                'question_id' => 42,
                'weight' => 0,
                'answer' => 'أعضاء الفريق يتناقشون بحده للوصول إلى الهدف المطلوب',
                'symbol_id' => 7,
            ],
            [
                'question_id' => 43,
                'weight' => 0,
                'answer' => 'أسعى إلى تطوير الأمر الذي بين يدي',
                'symbol_id' => 2,
            ],
            [
                'question_id' => 43,
                'weight' => 0,
                'answer' => 'أسعى لإيجاد فكرة جديدة وتجربة أمر جديد',
                'symbol_id' => 6,
            ],
            [
                'question_id' => 44,
                'weight' => 0,
                'answer' => 'أعطي انتباه للمنطق أكثر من المشاعر',
                'symbol_id' => 3,
            ],
            [
                'question_id' => 44,
                'weight' => 0,
                'answer' => 'أعطي انتباه للمشاعر أكثر من المنطق',
                'symbol_id' => 7,
            ],
        ];

        foreach ($answers as $answer) {
            Answer::create($answer);
        }
        $secondQuizAnswers = [
            [
                'answer' => 'اتفق بشدة',
                'weight' => 3
            ],
            [
                'answer' => 'أتفق',
                'weight' => 2
            ],
            [
                'answer' => 'محايد',
                'weight' => 1
            ],
            [
                'answer' => 'لا أتفق',
                'weight' => 0
            ],
        ];
        for ($i = 45; $i <= 158; $i++) {
            foreach ($secondQuizAnswers as $secondQuizAnswer) {
                Answer::create([
                    'question_id' => $i,
                    'answer' => $secondQuizAnswer['answer'],
                    'weight' => $secondQuizAnswer['weight']
                ]);
            }
        }
        $thirdQuizAnswers = [
            [
                'answer' => 'استمتع بشدة',
                'weight' => 4
            ],
            [
                'answer' => 'استمتع ',
                'weight' => 3
            ],
            [
                'answer' => 'محايد',
                'weight' => 2
            ],
            [
                'answer' => 'اكرهها',
                'weight' => 1
            ],
            [
                'answer' => 'اكرهها بشدة',
                'weight' => 0
            ],
        ];

        for ($j = 159 ; $j<=221; $j++) {
            foreach ($thirdQuizAnswers as $thirdQuizAnswer) {
                Answer::create([
                    'question_id' => $j,
                    'answer' => $thirdQuizAnswer['answer'],
                    'weight' => $thirdQuizAnswer['weight']
                ]);
            }
        }
        $fourthQuizAnswers = [
            [
              'question_id' => 222,
              'weight' => 3,
              'answer' => 'متحفظ/لا يشارك يُقيد ويكبت'
            ],
            [
              'question_id' => 222,
              'weight' => 2,
              'answer' => 'مؤثر لديه القدرة على الاقناع'
            ],
            [
              'question_id' => 222,
              'weight' => 1,
              'answer' => 'حذر بطيء ومتأني'
            ],
            [
              'question_id' => 222,
              'weight' => 0,
              'answer' => 'معبر، يُظهر ويكشف مشاعره'
            ],
            [
              'question_id' => 223,
              'weight' => 3,
              'answer' => 'ريادي/رائد، يجرب افكار جديدة'
            ],
            [
              'question_id' => 223,
              'weight' => 2,
              'answer' => 'سديد/دقيق، محدد'
            ],
            [
              'question_id' => 223,
              'weight' => 1,
              'answer' => 'محمس/مشوق، متلهف'
            ],
            [
              'question_id' => 223,
              'weight' => 0,
              'answer' => 'مكتفي/قنوع، راض'
            ],
            [
              'question_id' => 224,
              'weight' => 3,
              'answer' => 'باذل/مضحي، سعيد بمساعدة الاخرين'
            ],
            [
              'question_id' => 224,
              'weight' => 2,
              'answer' => 'حيوي/نشيط، مفعم بالحيوية'
            ],
            [
              'question_id' => 224,
              'weight' => 1,
              'answer' => 'جرئ/مقدام. لديه الجرأة والجسارة لخوض المخاطر'
            ],
            [
              'question_id' => 224,
              'weight' => 0,
              'answer' => 'محدد/مدقق، ينجز المهام بدقة شديدة'
            ],
            [
              'question_id' => 225,
              'weight' => 3,
              'answer' => 'مجادل، يتشاجر مع الاخرين'
            ],
            [
              'question_id' => 225,
              'weight' => 2,
              'answer' => 'كثير الشكوك، يريد ان يرى دليل او اثبات'
            ],
            [
              'question_id' => 225,
              'weight' => 1,
              'answer' => 'غير حاسم/متردد، يتخذ القرارات بصعوبة'
            ],
            [
              'question_id' => 225,
              'weight' => 0,
              'answer' => 'يصعب التكهن بتصرفاته، مختلف دائمًا'
            ],
            [
              'question_id' => 226,
              'weight' => 3,
              'answer' => 'يُقدر ويحترم الاخرين'
            ],
            [
              'question_id' => 226,
              'weight' => 2,
              'answer' => 'منطلق/غير متحفظ، غير خجول، كثير الكلام، يشارك بافكاره'
            ],
            [
              'question_id' => 226,
              'weight' => 1,
              'answer' => 'صبور، يستمع مع الاحتفاظ بهدوئه'
            ],
            [
              'question_id' => 226,
              'weight' => 0,
              'answer' => 'شجاع/مقدام، لديه الشجاعة للقيام بالاعمال'
            ],
            [
              'question_id' => 227,
              'weight' => 3,
              'answer' => 'مقنع للاخرين، يستطيع اقناعهم بآراءه'
            ],
            [
              'question_id' => 227,
              'weight' => 2,
              'answer' => 'يعتمد على نفسه، لا يعتمد على الاخرين'
            ],
            [
              'question_id' => 227,
              'weight' => 1,
              'answer' => 'منطقي، تفكير سديد، يفكر في السبب والتأثير'
            ],
            [
              'question_id' => 227,
              'weight' => 0,
              'answer' => 'لطيف مع الآخرين'
            ],
            [
              'question_id' => 228,
              'weight' => 3,
              'answer' => 'حذر، حريص'
            ],
            [
              'question_id' => 228,
              'weight' => 2,
              'answer' => 'هادئ المزاج، لا يغضب بسهولة'
            ],
            [
              'question_id' => 228,
              'weight' => 1,
              'answer' => 'حاسم، واضح ومؤكد في اتخاذ القرارات'
            ],
            [
              'question_id' => 228,
              'weight' => 0,
              'answer' => 'باعث على الفرح والمرح. مُضحك'
            ],
            [
              'question_id' => 229,
              'weight' => 3,
              'answer' => 'يتمتع بالشعبية، معروف ومحبوب من الجميع'
            ],
            [
              'question_id' => 229,
              'weight' => 2,
              'answer' => 'واثق بشدة/قاطع'
            ],
            [
              'question_id' => 229,
              'weight' => 1,
              'answer' => 'يسعى للكمال والمثالية، يجب انجاز المهام بالضبط وباعلى جودة ودقة'
            ],
            [
              'question_id' => 229,
              'weight' => 0,
              'answer' => 'كريم، غير اناني'
            ],
            [
              'question_id' => 230,
              'weight' => 3,
              'answer' => 'ينبض بالحياة، مبهج، مرح، متفرد'
            ],
            [
              'question_id' => 230,
              'weight' => 2,
              'answer' => 'خجول/متحفظ، لا يجذب الانتباه لنفسه'
            ],
            [
              'question_id' => 230,
              'weight' => 1,
              'answer' => 'يسهل التعامل معه، هادئ ومسترخ'
            ],
            [
              'question_id' => 230,
              'weight' => 3,
              'answer' => 'عنيد/غير مرن، لا يسعى للتغيير'
            ],
            [
              'question_id' => 231,
              'weight' => 2,
              'answer' => 'منظم'
            ],
            [
              'question_id' => 231,
              'weight' => 1,
              'answer' => 'متفائل، يرى الجزء أو المنظور الأفضل'
            ],
            [
              'question_id' => 231,
              'weight' => 0,
              'answer' => 'مثابر، يرفض الاستسلام'
            ],
            [
              'question_id' => 231,
              'weight' => 3,
              'answer' => 'متأقلم/متكيف، يستطيع التأقلم مع اي وضع وايجاد مكان له'
            ],
            [
              'question_id' => 232,
              'weight' => 2,
              'answer' => 'متحفظ، يكبت افكاره ولا يشاركها'
            ],
            [
              'question_id' => 232,
              'weight' => 1,
              'answer' => 'ثابت، راسخ، جدير بالثقة'
            ],
            [
              'question_id' => 232,
              'weight' => 0,
              'answer' => 'عنيف، يتصرف بطريقة قوية وقاسية'
            ],
            [
              'question_id' => 232,
              'weight' => 3,
              'answer' => 'جذاب، محبوب من الاخرين'
            ],
            [
              'question_id' => 233,
              'weight' => 2,
              'answer' => 'حلو المعشر، مثير للاهتمام'
            ],
            [
              'question_id' => 233,
              'weight' => 1,
              'answer' => 'مغامر، يحب تجربة الأفكار الجديدة'
            ],
            [
              'question_id' => 233,
              'weight' => 0,
              'answer' => 'منضبط، ملتزم، يعمل افضل في وجود القواعد'
            ],
            [
              'question_id' => 233,
              'weight' => 3,
              'answer' => 'متأني، متروي في التفكير بعناية'
            ],
            [
              'question_id' => 234,
              'weight' => 2,
              'answer' => 'يعطي اوامر، مسيطر'
            ],
            [
              'question_id' => 234,
              'weight' => 1,
              'answer' => 'متهور/مندفع'
            ],
            [
              'question_id' => 234,
              'weight' => 0,
              'answer' => 'بطيء'
            ],
            [
              'question_id' => 234,
              'weight' => 3,
              'answer' => 'ناقد'
            ],
            [
              'question_id' => 235,
              'weight' => 2,
              'answer' => 'حماسي، ملئ بالنشاط والتحفيز'
            ],
            [
              'question_id' => 235,
              'weight' => 1,
              'answer' => 'ذو شخصية تحليلية، يستطيع تفكيك الموضوع لخطوات صغيرة'
            ],
            [
              'question_id' => 235,
              'weight' => 0,
              'answer' => 'متعاطف، متفهم للمشاعر'
            ],
            [
              'question_id' => 235,
              'weight' => 3,
              'answer' => 'عاقد العزم، واثق الخطي، ينجز المهام بطريقته'
            ],
            [
              'question_id' => 236,
              'weight' => 2,
              'answer' => 'ثابت/راسخ، لا يتغير، يُعتمد عليه'
            ],
            [
              'question_id' => 236,
              'weight' => 1,
              'answer' => 'قوي الشخصية، يجعل الاخرين ينجزون المهام'
            ],
            [
              'question_id' => 236,
              'weight' => 0,
              'answer' => 'نشيط، مفعم بالحيوية'
            ],
            [
              'question_id' => 236,
              'weight' => 3,
              'answer' => 'لا يحمل هم، هادئ، ليس في عجلة من امره'
            ],
            [
              'question_id' => 237,
              'weight' => 2,
              'answer' => 'مؤثر على الأشخاص والأحداث'
            ],
            [
              'question_id' => 237,
              'weight' => 1,
              'answer' => 'لطيف، مُعين، يريد المساعدة'
            ],
            [
              'question_id' => 237,
              'weight' => 0,
              'answer' => 'مستقل، واثق من نفسه، لا يؤثر عليه الاخرون بسهولة'
            ],
            [
              'question_id' => 237,
              'weight' => 3,
              'answer' => 'منظم/مرتب'
            ],
            [
              'question_id' => 238,
              'weight' => 2,
              'answer' => 'مثالي، يسعى للكمال ولأفضل الأشياء'
            ],
            [
              'question_id' => 238,
              'weight' => 1,
              'answer' => 'يتمتع بالشعبية، محبوب من الاخرين'
            ],
            [
              'question_id' => 238,
              'weight' => 0,
              'answer' => 'مُبهج عطوف وودود'
            ],
            [
              'question_id' => 238,
              'weight' => 3,
              'answer' => 'يتكلم باقناع وصراحة، يتحدث بجرأة'
            ],
            [
              'question_id' => 239,
              'weight' => 2,
              'answer' => 'غير صبور، لا يستريح، متلهف لفعل شئ ما'
            ],
            [
              'question_id' => 239,
              'weight' => 1,
              'answer' => 'جاد، مُخلِص، يعمل بجدية، لا يمزح'
            ],
            [
              'question_id' => 239,
              'weight' => 0,
              'answer' => 'مماطل، يؤجل المهام حتى آخر دقيقة'
            ],
            [
              'question_id' => 239,
              'weight' => 3,
              'answer' => 'عاطفي، يُظهر مشاعره بسهولة'
            ],
            [
              'question_id' => 240,
              'weight' => 2,
              'answer' => 'منافس، يسعى لانجاز الأشياء بدقة'
            ],
            [
              'question_id' => 240,
              'weight' => 1,
              'answer' => 'تلقائي/عفوي، لا يضع خطط'
            ],
            [
              'question_id' => 240,
              'weight' => 0,
              'answer' => 'مخلص/وفي، شخص حقيقي مع اصدقائه'
            ],
            [
              'question_id' => 240,
              'weight' => 3,
              'answer' => 'يأخذ في الاعتبار كل الاحتمالات، يراعي الأمور بعناية'
            ],
            [
              'question_id' => 241,
              'weight' => 2,
              'answer' => 'مُضحي'
            ],
            [
              'question_id' => 241,
              'weight' => 1,
              'answer' => 'مُجامل/مُلاطف'
            ],
            [
              'question_id' => 241,
              'weight' => 0,
              'answer' => 'مقنع. يصل الى اتفاق'
            ],
            [
              'question_id' => 241,
              'weight' => 3,
              'answer' => 'شجاع/جرئ، لا يخاف'
            ],
            [
              'question_id' => 242,
              'weight' => 2,
              'answer' => 'يعتمد على الآخرين'
            ],
            [
              'question_id' => 242,
              'weight' => 1,
              'answer' => 'متقلب/طائش، يتغير فجأة، يتبع نزواته'
            ],
            [
              'question_id' => 242,
              'weight' => 0,
              'answer' => 'عقلاني/قليل المشاعر/يُظهر مشاعر قليلة'
            ],
            [
              'question_id' => 242,
              'weight' => 3,
              'answer' => 'لحوح، عنيف ولديه اصرار'
            ],
            [
              'question_id' => 243,
              'weight' => 2,
              'answer' => 'متسامح، يقبل الاخرين'
            ],
            [
              'question_id' => 243,
              'weight' => 1,
              'answer' => 'يتمسك بالتقليد/نمطي، يتبع الخطوات المعتادة لانجاز المهام'
            ],
            [
              'question_id' => 243,
              'weight' => 0,
              'answer' => 'مؤثر/محفز، يضع اسباب مشجعة للتفكير والعمل'
            ],
            [
              'question_id' => 243,
              'weight' => 3,
              'answer' => 'محرك/موجه، يأمر ويُشرف'
            ],
        ];

        foreach ($fourthQuizAnswers as $fourthQuizAnswer) {
            Answer::create($fourthQuizAnswer);
        }


    }
}
