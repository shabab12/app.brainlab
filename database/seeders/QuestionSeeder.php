<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $questions = [
            [
                'quiz_id' => 1,
                'question' => ':في اللقائات',
                'order' => 1,
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"في العادة أصل قبل الموعد المحدد",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"في العادة أصل في اللحظات الأخيرة أو حتى بعد الموعد",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'order' => 2,
                'question' => 'عندما تكون في حفلة، أو نشاط اجتماعي، أنت:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"تتفاعل مع الكثير من الناس، بما فيهم الغرباء",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"تتفاعل مع قلة من الناس، معظمهم ممن تعرفهم مسبقاً",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'order' => 2,
                'question' => 'لدي اهتمام أكبر بالموضوعات التي',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"تتحدث عن الأفكار والمفاهيم",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"تصف الأحداث والحقائق",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'order' => 3,
                'question' => 'عندما اتخذ قرار فإنني أصرف انتباه أكثر لـ:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"المنطق والتبرير خلف هذا القرار",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"تأثير هذا القرار على حياة الآخرين",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أفضل التواصل عن طريق:',
                'order' => 4,

                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"الكتابة (مثل الإيميل والواتساب)",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"التحدث (مثل الهاتف)",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'order' => 5,
                'question' => 'ما يثير اهتمامي أكثر:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"تخيل المستقبل",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"التركيز على الحاضر",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'order' => 6,
                'question' => 'ما يثير اهتمامي أكثر:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"تخيل المستقبل",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"التركيز على الحاضر",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'order' => 7,
                'question' => 'بعد حضور حدث اجتماعي كبير:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أشعر بأنني متعب وأريد قضاء وقتٍ لوحدي",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أشعر بالحماس والرغبة في أن أتحدث مع آخرين عن الحدث",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'بخصوص إنجاز الأوراق المطلوبة:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"في العادة أجهز الأوراق المطلوبة قبل الوقت المحدد",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"في العادة أجهز الأوراق المطلوبة في اللحظات الأخيرة",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أنا أتعلم بشكل أفضل عبر:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"مناقشة الموضوع مع آخرين",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"دراسة الموضوع لوحدي",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'انظر لنفسي على أنني:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"شخص يتوجه نحو الأفكار",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"شخص يتوجه نحو النتائج",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'يصفني أصدقائي بأنني:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"شخص يستطيعون الفضفضة له بأي شيء",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"شخص يعطي الرأي المنطقي والعقلاني",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أثناء العمل على منتج معين.. فأنا أفكر أكثر في:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"إنجازه بالطريقة التقليدية",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"إنجازه بطريقتك الخاصة",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أنا أفضل:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"العمل بشكل مستمر على مهمة واحدة حتى يتم إتمامها",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"العمل على تنفيذ عدة مهام في نفس الوقت",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما يجب علي القيام بعمل ما:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أبدأ بالعمل دون الكثير من التخطيط، وأسعى للتطوير لاحقاً",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أقوم بالتخطيط لكل جزئية منه مسبقاً وأنفذه خطوة بخطوة",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما أتعامل مع مشكلة ما، هل:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أعطي انتباه للأمور التي تحدث في الوقت الحالي",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أعطي انتباه للأمور التي قد تحدث في المستقبل",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أنا أفضل المعلم:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"الذكي والمتمكن علمياً",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"المتفهم للطلاب والقريب منهم",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أنا في المعتاد',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"اتحدث عن نفسي بقدر محدود",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أتحدث عن كل شيء يخصني تقريباً",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما أكون في علاقة مع شخص آخر، فأنا أقدر:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"التوافق العاطفي والقدرة على التعبير عن المشاعر والاحتياجات بين الطرفين",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"التوافق العقلي والقدرة على المناقشة بصورة منطقية ومتزنة",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               }
                            ]',
            ],

            [
                'quiz_id' => 1,
                'question' => 'عندما تُسند إلي مهمة ما ، فأنا أفضل:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أفضل الحصول على شرح كامل لتفاصيلها والخطوات التي يجب علي إنجازها قبل البدء",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أفضل الحصول على فكرة عامة عن المهمة، وأقوم بالتخطيط لها حسب ما أراه مناسباً.",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أشعر بارتياح أكثر عندما',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"اتبع القواعد والطرق المجربة والمختبرة من قبل",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أحاول اتباع طرق جديدة غير معتادة",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أميل للتصديق بحجة ما أكثر عندما:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"تكون منطقية حسب تحليلي الشخصي",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"تكون قادمة من مصدر موثوق",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما أتناقش مع شخص آخر فقد تعودت على:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"طرح العديد من الأفكار دون أن أفكر بها بشكل دقيق.",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"طرح القليل من الأفكار بعد أن أخضعها للتفكير والتمحيص.",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'من طبيعتي أن يومي المألوف هو يوم:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"منظم.",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"مرن",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'إذا خُيّرت في طبيعة المهمة التي سأتولاها، فسأختار:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"التخطيط ووضع الخطوط العريضة",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"التنفيذ والوصول إلى نتائج",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أستطيع بسهولة أن ألاحظ:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"إذا كان الشخص بحاجة إلى دعم ومساندة",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"إذا كان الشخص يتحدث بكلام غير منطقي",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما أتناول موضوعاً جديداً ، فإنني أركز على:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"التفاصيل أولاً",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"الصورة العامة أولاً",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما أعمل لفترة طويلة فإنني أقضي فترات الراحة في:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"ابحث عن أشخاص آخرين أتحدث معهم",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"ابحث عن مكان هادئ للاسترخاء",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أجد نفسي مرتاحاً في التواجد بين أشخاص:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"واقعيين وعمليين",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أصحاب رؤية",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما يكون هناك مبرر لقطع العلاقة مع شخص ما، فأنا:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أتردد وأجد صعوبة في ذلك",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أقوم بقطع العلاقة معه رغم أن ذلك قد يضايقني",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما يرتكب زميل خطأ:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أقوم بتوضيح خطئه بصراحة وبشكل مباشر، حتى وإن تسبب ذلك في جرح مشاعره ",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"ألفت انتباهه للخطأ بشكل غير مباشر وبدون جرح مشاعره، وقد لا أقول شيئاً إذا كان ذلك سيضايقه",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'من الأمور التي تساعدني على التفكير في أمر ما:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"عندما أتحدث عن هذا الأمر مع الآخرين ",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"عندما أفكر فيه في جو لا تشتيت فيه",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'من اجل اتخاذ القرار حول عملي في المستقبل',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أميل إلى ترك خياراتي مفتوحة ",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أميل إلى تحديد الخيار الأنسب والإلتزام به",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'في اللقاءات الاجتماعية، تجدني الشخص الذي:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"يقدم الأشخاص لبعضهم البعض ",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"الشخص الذي يتم تقديمه للآخرين",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أشعر بأنني مندمج أكثر مع:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"الأفكار المجردة ",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"الأفعال الملموسة",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما أكون مع أصدقائي، أفضل التحدث عن:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"المفاهيم والآراء ",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"الحقائق المثبتة",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أفضل الذهاب إلى الحفلة التي تكون:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"منظمة حيث يتم فيها تجهيز كل شيء مسبقاً ",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"عفوية حيث يشارك الجميع في ترتيبها كما يرغبون",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'يثني علي أصدقائي لأنني:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"طيب القلب ومتعاطف ",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"عقلاني وأتعامل مع الأمور بدهاء",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أفضل وسيلة لإنتاج عمل مميز هو:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"حينما أقضي الوقت لوحدي حيث أستطيع التركيز ",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"حينما نقوم بمناقشة العمل بشكل جماعي",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'في عطلة نهاية الأسبوع، هل تفضل أن تقضي وقتك :',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"مع الآخرين ",
                                     "weight":"0",
                                     "symbol":"1"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"مع نفسك أو مع عائلتك الصغيرة ",
                                     "weight":"0",
                                     "symbol":"5"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'عندما تعمل على شيء هل تفضل أن يكون العمل:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"له موعد تسليم محدد ",
                                     "weight":"0",
                                     "symbol":"4"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"له موعد تسليم مفتوح ",
                                     "weight":"0",
                                     "symbol":"8"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أفضل العمل مع هذا الفريق:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أعضاء الفريق على اتفاق ، ويعملون بتناغم ",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أعضاء الفريق يتناقشون بحده للوصول إلى الهدف المطلوب ",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'أنا في المعتاد',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أسعى إلى تطوير الأمر الذي بين يدي ",
                                     "weight":"0",
                                     "symbol":"2"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أسعى لإيجاد فكرة جديدة وتجربة أمر جديد ",
                                     "weight":"0",
                                     "symbol":"6"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 1,
                'question' => 'ما يصفني بشكل أفضل هو:',
                'answers' => '[
                               {
                                  "layout":"wysiwyg",
                                  "key":"ghpyChxhNtmXG2h2",
                                  "attributes":{
                                     "answer":"أعطي انتباه للمنطق أكثر من المشاعر ",
                                     "weight":"0",
                                     "symbol":"3"
                                  }
                               },
                               {
                                  "layout":"wysiwyg",
                                  "key":"jdGv67vNbbxuqZhx",
                                  "attributes":{
                                     "answer":"أعطي انتباه للمشاعر أكثر من المنطق ",
                                     "weight":"0",
                                     "symbol":"7"
                                  }
                               }
                            ]',
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'إصلاح الأجهزة الإلكترونية '
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'مناقشة الخطط الاقتصادية المستقبلية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'الاعتناء بكبار السن'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'القيام بالأعمال التي تسير وفق إجراءات محددة وواضحة '
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'كتابة قصة أو رواية أو مسرحية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'العمل في مشروع لتشييد الجسور'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'إدارة أعمال شخصية مشهورة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'الاستماع إلى مشاكل الناس'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'متابعة آخر الاختراعات العلمية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'مراجعة دقة استبيانات التعداد السكاني'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'زيارة معرض حول التجارة في الصين'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'تدريس أطفال المرحلة الابتدائية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'العمل في حفر آبار النفط'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'تنظيم ملفات المرضى في مستشفى'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'المشاركة في بحث علمي'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'المشاركة في تمثيل مسرحية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'تقديم النصح للآباء حول طرق التربية السليمة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'العناية بحديقة المنزل '
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'تصميم إعلان لشركة كبرى'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'إطلاق عمل تجاري خاص بي'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'التحقق من صحة الحسابات في ميزانية الشركة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'زيارة معارض الكتاب'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'صيد الحيوانات والطيور'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'تدريب المعلمين على التعامل مع الطلاب المزعجين'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'تصميم كؤوس جميلة ومزهريات غير مألوفة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'إقناع صاحب محل بأن يبيع نوع جديد من الهواتف'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'تسجيل مفصّل لدخلي ومصروفاتي'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'إجراء بحث علمي عن الاختلافات بين الشعوب'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'المشاركة في أنشطة في دار أيتام'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'القيام بتعديلات على محرك السيارة لكي تزيد من سرعتها'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'تأليف كتاب حول قضية ما'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'تمثيل الطلاب أمام إدارة المدرسة أو الجامعة من أجل الدفاع عن حقوقهم'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'تسجيل البضائع الصادرة والواردة إلى مخزن'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'مساعدة المرضى المصابين بالسرطان'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'أخذ دورة في النجارة وأدواتها'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'ابتكار تصميم جديد لأثاث المكاتب'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'القيام بتجارب باستخدام العناصر الكيميائية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'إدارة محل كبير لبيع الملابس'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'القيام بالأعمال المتكررة أو الروتينية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'توفير الحماية لمحمية تحتوي على حيوانات نادرة وثمينة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'تقديم النصح للطلاب المنضمين للدراسة حديثا'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'تصميم علبة جذابة لمنتج ما'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'دراسة الكائنات الحية الدقيقة مثل البكتريا والفيروسات'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'التعرف على رجال أعمال مشاركين في معرض تجاري'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'مراقبة ومتابعة إجراءات السلامة في مصنع'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'تشغيل آلة لتصنيع الأدوات البلاستيكية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'نحت قطعة خشبية على شكل أحد المشاهير'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'تقديم الاستشارات لمن يعاني من مشكلات أسرية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'المتاجرة بالأسهم'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'استخدام تليسكوب لدراسة سطح القمر والكواكب'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'تعبئة استمارات ضريبة الدخل والزكاة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'فك وتركيب آلة أو جهاز'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'معالجة صعوبات النطق لدى الأطفال'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'ابتكار شخصيات كرتونية أو شخصيات مضحكة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'جمع إحصاءات حول انتشار مرض أو أي ظاهرة اخرى'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'قيادة صف أو مجموعة في نشاط مدرسي'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'قراءة المجلات العلمية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'تقديم النصح لمدمني المخدرات للإقلاع والتوقف عنها'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'نصب خيمة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'زخرفة مصنوعات يدوية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'حل المعادلات الرياضية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'تسويق مشروع تجاري على رجال أعمال'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'تنظيم وترتيب مواعيد طبيب متخصص'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'إصلاح أعطال الكهرباء والسباكة في المنزل'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'تأليف أغنية أو أنشودة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'حضور جلسة لمناقشة كتاب مشهور'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'العمل في مجال بيع وشراء الأراضي'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'مراجعة وتصحيح الخطابات الرسمية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'تقديم الدعم المعنوي لعائلة لديها ولد مريض'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'العمل في تصميم الأزياء'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'الإشراف على عمل مسوقين لمنتج جديد في السوق'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'المشاركة في سباق للسيارات'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'شرح ابتكار جديد في معرض علمي'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'القيام بالأعمال المكتبية والسكرتارية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'اكتشاف الموهوبين وتطوير قدراتهم'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'العمل في مزرعة سمك أو جمبري على الشاطئ'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'تطوير نظام جديد من أجل حل مشكلة ما'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'الدفاع عن شركة في قضية قانونية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'قراءة الشعر'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'تنظيم الأرشيف والسجلات'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'السعي للحصول على عقد لتأثيث مبنى كبير'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'حضور برنامج تدريب على الرسم باستخدام قلم الرصاص'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'العمل كموظف إدخال بيانات'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'التطوع في أعمال جمعية خيرية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'أخذ دورة حول استخدام الموسوعات والقواميس'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'دراسة الأسباب الكامنة خلف قضية ما'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'تقديم الدعم النفسي لأشخاص تعرضوا لكارثة طبيعية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'مراجعة الضرائب المستحقة على شركة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'التفاوض مع الآخرين والتأثير عليهم'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'تصميم الديكور والأضواء والتأثيرات الخاصة لمسرحية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'رعاية الحيوانات الأليفة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'حضور أنشطة الجمعيات العلمية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'جمع التبرعات للفقراء'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'أداء واجباتي المدرسية بشكل مرتب ومنظم'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'استخدام الأدوات الميكانيكية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'حضور دورة حول كيفية إدارة الموظفين'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'حضور دورة في الإخراج السينمائي'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'مساعدة أسر السجناء في شؤون حياتهم '
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'حضور محاضرة حول الظواهر والأحداث العلمية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'تركيب قطع من الأثاث'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'أداء المهام بدقة وكما هو مطلوب'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'زيارة المعارض الفنية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'الأعمال الموسيقية أو الإنشادية'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'إدارة الأعمال اليومية في فندق'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'العمل كبحار على سفينة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'التصوير الفوتوغرافي'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'تأهيل المعاقين عقليا وتدريبهم'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 15,
                'question' => 'العمل في مختبر فيزيائي'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 10,
                'question' => 'العمل كرسام'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 12,
                'question' => 'دهان جدران المنزل'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'البحث عن أفضل الفرص الاستثمارية المربحة'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 11,
                'question' => 'حضور دورة في المحاسبة ومسك الدفاتر'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 13,
                'question' => 'المشاركة في حل مشكلة الأميّة لدى كبار السن'
            ],
            [
                'quiz_id' => 2,
                'domain_id' => 14,
                'question' => 'متابعة الأخبار التجارية والاقتصادية المحلية'
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 1,
                'question' => 'لدي القدرة على تقديم الأفكار والمعلومات للمستمع أمامي بطريقة مختصرة ومفهومة',
                'domain_id' => 9
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 2,
                'question' => 'لدي القدرة على توضيح الأفكار والمعلومات عن طريق الكتابة بطريقة واضحة وجذابة',
                'domain_id' => 9
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 3,
                'question' => 'لدي القدرة على الاستماع لما يقوله الآخرون دون مقاطعة وأستوعبه وأسأله عن الأمور غير الواضحة لي',
                'domain_id' => 9
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 4,
                'question' => 'لدي القدرة على صياغة وتقديم العروض التقديمية بطريقة جذابة ومقنعة ',
                'domain_id' => 9
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 5,
                'question' => 'لدي القدرة على التحدث أمام جمهور من الناس بثقة وبطريقة جذابة ومقنعة',
                'domain_id' => 9
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 6,
                'question' => 'لدي القدرة على قيادة نقاش وتيسيره ضمن مجموعة من أجل للوصول إلى هدف محدد',
                'domain_id' => 9
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 7,
                'question' => 'لدي القدرة على استخدام تعبيرات الوجه ونبرة الصوت وحركات الجسد بطريقة فعالة لإيصال رسالة معينة',
                'domain_id' => 9
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 8,
                'question' => 'لدي القدرة على متابعة تنفيذ المهام المقررة بفعالية',
                'domain_id' => 5
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 9,
                'question' => 'لدي القدرة على تنظيم الاجتماعات عبر إعداد جدول الأعمال، وأخذ الملاحظات، وإعداد المحاضر',
                'domain_id' => 5
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 10,
                'question' => 'لدي القدرة على تسجيل التعاملات المالية المختلفة ووضع الميزانيات وأرشفة الفواتير',
                'domain_id' => 5
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 11,
                'question' => 'لدي القدرة على التعامل مع برامج الحاسب الآلي المكتبية بتميز مثل الوورد والاكسل وغيرها',
                'domain_id' => 5
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 12,
                'question' => 'لدي القدرة على جدولة المواعيد والقيام بالحجوزات بدقة ودون أخطاء',
                'domain_id' => 5
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 13,
                'question' => 'لدي القدرة على فرز وتصنيف وترتيب وحفظ واسترجاع البيانات والمعلومات والسجلات والمستندات الرسمية ',
                'domain_id' => 5
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 14,
                'question' => 'لدي القدرة على مراجعة المستندات والإجراءات والتأكد من صحتها وخلوها من الأخطاء',
                'domain_id' => 5
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 15,
                'question' => 'لدي القدرة على مراقبة التغييرات والمؤشرات من أجل التأكد من أن الأجهزة تعمل بالشكل المطلوب',
                'domain_id' => 8
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 16,
                'question' => 'لدي القدرة على تنصيب وتشغيل الأجهزة والتحكم بها من أجل أداء مهمتها بالشكل المطلوب',
                'domain_id' => 8
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 17,
                'question' => 'لدي القدرة على فحص واختبار أداء جهاز أو آلة ما والحكم عليها حسب معايير معينة',
                'domain_id' => 8
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 18,
                'question' => 'لدي القدرة على استخدام اليدين أو الأصابع بمهارة ودقة لإمساك الأشياء أو معالجتها أو تجميعها',
                'domain_id' => 8
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 19,
                'question' => 'لدي القدرة على إصلاح الأخطاء والعيوب في جهاز ما حتى يعود للعمل',
                'domain_id' => 8
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 20,
                'question' => 'لدي القدرة على قراءة المخططات الإنشائية أو تلك التي تصف الأجهزة التقنية واللوحات الإلكترونية وغيرها',
                'domain_id' => 8
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 21,
                'question' => 'لدي القدرة على اختيار المعدات أو الأجهزة التقنية أو البرامج الحاسوبية التي تلبي احتياجات العملاء وتحل مشكلاتهم',
                'domain_id' => 8
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 22,
                'question' => 'لدي القدرة على التقاط ومراقبة الظواهر والأنماط المتعلقة بحدث أو مشكلة ما، ووضع تفسيرات لها أو اكتشاف الفرص من ورائها',
                'domain_id' => 7
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 23,
                'question' => 'لدي القدرة على تحديد البيانات التي أحتاج إليها، وكيفية جمعها، ومن ثم تحليلها والخروج باستنتاجات مفيدة منها ',
                'domain_id' => 7
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 24,
                'question' => 'لدي القدرة على تطبيق العمليات الحسابية للوصول إلى حلول للمشكلات المختلفة',
                'domain_id' => 7
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 25,
                'question' => 'لدي القدرة على وضع تصور حول المستقبل؛ اتجاهاته وفرصه وتحدياته',
                'domain_id' => 7
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 26,
                'question' => 'لدي القدرة على قراءة واستيعاب المعلومات والبيانات المتاحة من أجل الوصول إلى استنتاج أو قرار ما',
                'domain_id' => 7
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 27,
                'question' => 'لدي القدرة على تحليل المشكلات وتحديد نقاط القوة والضعف فيها ومن ثم تطبيق القواعد المنطقية عليها للوصول إلى تفسيرات صحيحة أو حلول بديلة',
                'domain_id' => 7
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 28,
                'question' => 'لدي القدرة على تعلم موضوعات جديدة وإتقان مهارات جديدة بشكل فعال',
                'domain_id' => 7
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 29,
                'question' => 'لدي القدرة على تنسيق العمل ضمن مجموعة من الناس بشكل منتج وفعال',
                'domain_id' => 3
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 30,
                'question' => 'لدي القدرة على تكوين العلاقات مع الآخرين من مختلف الأعمار والخلفيات بسهولة',
                'domain_id' => 3
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 31,
                'question' => 'لدي القدرة على التواصل مع أشخاص من ثقافات وأعراق مختلفة وفهمهم وكسب ودهم',
                'domain_id' => 3
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 32,
                'question' => 'لدي القدرة على تسوية الخلافات والشكاوى عبر التفاوض مع الأطراف المعنية والخروج بحلول مرضية ',
                'domain_id' => 3
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 33,
                'question' => 'لدي القدرة على العمل ضمن مجموعة من الأشخاص لتحقيق هدف مشترك',
                'domain_id' => 3
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 34,
                'question' => 'لدي القدرة على اكتشاف الاختلافات الفردية بين الأشخاص وفهم شخصياتهم وقيمهم وتوقع ردات أفعالهم ',
                'domain_id' => 3
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 35,
                'question' => 'لدي القدرة على بناء علاقات صداقة قوية ومستمرة لفترة طويلة',
                'domain_id' => 3
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 36,
                'question' => 'لدي القدرة على  إجراء تقييم لأداء الموظف الذي يعمل معي والنتائج التي حققها بناءً على مسؤوليات وظيفته',
                'domain_id' => 6
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 37,
                'question' => 'لدي القدرة على  إجراء تقييم لأداء الموظف الذي يعمل معي والنتائج التي حققها بناءً على مسؤوليات وظيفته',
                'domain_id' => 6
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 38,
                'question' => 'لدي القدرة على وضع خطة تنفيذية مفصّلة توضح الأعمال المطلوب إنجازها للوصول إلى الهدف المنشود',
                'domain_id' => 6
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 39,
                'question' => 'لدي القدرة على فهم طبيعة العمليات التجارية في المنظمة / القطاع الذي أعمل فيه والمؤثرات عليها',
                'domain_id' => 6
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 40,
                'question' => 'لدي القدرة على التعرف على الخيارات المتاحة ومن ثم تحديد ما يجب فعله من هذه الخيارات',
                'domain_id' => 6
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 41,
                'question' => 'لدي القدرة على إسناد بعض صلاحيات العمل للشخص المناسب في الوقت المناسب',
                'domain_id' => 6
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 42,
                'question' => 'لدي القدرة على إيصال النقد والملاحظات إلى الآخرين بطريقة مفيدة وغير جارحة',
                'domain_id' => 6
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 43,
                'question' => 'لدي القدرة على تحفيز الآخرين ودفعهم للقيام بالسلوكيات المطلوبة',
                'domain_id' => 2
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 44,
                'question' => 'لدي القدرة على متابعة أداء الأفراد أو المجموعات وتوجيههم من أجل تحقيق هدف مشترك',
                'domain_id' => 2
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 45,
                'question' => 'لدي القدرة على إقناع شخص أو مجموعة من أجل القيام بفعل معين أو تغيير رأي لتحقيق هدف محدد',
                'domain_id' => 2
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 46,
                'question' => 'لدي القدرة على التواصل مع الجمهور لتعريفهم بسلعة ما أو الاستفادة من خدمة ما',
                'domain_id' => 2
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 47,
                'question' => 'لدي القدرة على إتمام عمليات بيع سلعة أو خدمة لشخص أو لمجموعة',
                'domain_id' => 2
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 48,
                'question' => 'أقوم بتحفيز أشخاص من أقسام / منظمات / قطاعات مختلفة من أجل العمل سوية لتحقيق أهداف مشتركة',
                'domain_id' => 2
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 49,
                'question' => 'لدي القدرة على فهم وجهة نظر الطرف الاخر والوصول إلى أفضل اتفاقية مناسبة للطرفين',
                'domain_id' => 2
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 50,
                'question' => 'لدي القدرة على مساندة الآخرين ودعمهم في وجه الظروف الصعبة التي يواجهونها',
                'domain_id' => 4
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 51,
                'question' => 'لدي القدرة على تقديم المساعدة للأشخاص والاستماع إليهم وحل مشكلاتهم',
                'domain_id' => 4
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 52,
                'question' => 'لدي القدرة على استخدام طرق ووسائل مختلفة لإكساب الآخرين معلومة أو مهارة محددة',
                'domain_id' => 4
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 53,
                'question' => 'لدي القدرة على تقييم حالة أو مشكلة معينة وتقديم النصيحة المناسبة للتعامل معها',
                'domain_id' => 4
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 54,
                'question' => 'لدي القدرة على استشعار ما يشعر به الآخرون، وعلى فهم وجهة نظرهم ومشاعرهم',
                'domain_id' => 4
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 55,
                'question' => 'لدي القدرة على تحديد فرص النمو والتطور لدى الآخرين، ومراقبة أي تطور يحرزونه، وتقديم الدعم والمساعدة في ذلك',
                'domain_id' => 4
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 56,
                'question' => ' لدي القدرة على طرح أسئلة تحفز الطرف الآخر للحديث من أجل فهم الواقع استكشاف الفرص والحلول الممكنة',
                'domain_id' => 4
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 57,
                'question' => 'لدي القدرة على ابتكار تصاميم مبدعة باستخدام الحاسب الآلي للتعبير عن فكرة أو إيصال رسالة ',
                'domain_id' => 1
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 58,
                'question' => 'لدي القدرة على جمع عناصر أو أجزاء مختلفة لبناء أفكار أو مفاهيم أو وسائل جديدة',
                'domain_id' => 1
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 59,
                'question' => 'لدي القدرة على رسم ما أراه أو أتخيله بطريقة جميلة ومميزة',
                'domain_id' => 1
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 60,
                'question' => 'لدي القدرة على نقل الأفكار والمشاعر عن طريق تمثيل شخصية ما',
                'domain_id' => 1
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 61,
                'question' => 'لدي القدرة على تلحين الأناشيد والأغاني بشكل مبدع',
                'domain_id' => 1
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 62,
                'question' => 'لدي القدرة على أخذ الصور الثابتة أو المتحركة بطريقة محترفة',
                'domain_id' => 1
            ],
            [
                'quiz_id' => 3,
                'skill_id' => 63,
                'question' => 'لدي القدرة على تخيل ما سيبدو عليه شيء ما قبل صنعه أو عندما يتغير بعض أجزائه',
                'domain_id' => 1
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 10,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 11,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 12,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 13,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 14,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 15,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 10,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 11,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 12,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 10,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 11,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 12,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 13,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 14,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 15,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 10,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 11,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 12,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 13,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 14,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 15,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
            [
                'quiz_id' => 4,
                'domain_id' => 10,
                'question' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك / اقرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك',
                'most_phrase' => 'اقرأ العبارات التالية واختر النشاط الأكثر انطباقاً عليك',
                'least_phrase' => 'قرأ العبارات التالية واختر النشاط الأقل انطباقاً عليك'
            ],
        ];

        foreach ($questions as $question) {
            Question::create($question);
        }

        $questionOrders = Question::skip(0)->take(44)->get();

        foreach ($questionOrders as $i => $questionOrder) {
            $questionOrder->order = $i + 1;
            $questionOrder->save();
        }

        $questionTwoOrders = Question::skip(44)->take(114)->get();

        foreach ($questionTwoOrders as $i => $questionTwoOrder) {
            $questionTwoOrder->order = $i + 1;
            $questionTwoOrder->save();
        }

        $questionThreeOrders = Question::skip(158)->take(63)->get();

        foreach ($questionThreeOrders as $i => $questionThreeOrder) {
            $questionThreeOrder->order = $i + 1;
            $questionThreeOrder->save();
        }

        $questionFourOrders = Question::skip(221)->take(22)->get();

        foreach ($questionFourOrders as $i => $questionFourOrder) {
            $questionFourOrder->order = $i + 1;
            $questionFourOrder->save();
        }
    }
}


