<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            TeamSeeder::class,
            UserSeeder::class,
            TypeSeeder::class,
            SymbolSeeder::class,
            SymbolReportSeeder::class,
            DomainSeeder::class,
            DomainReportSeeder::class,
            SkillSeeder::class,
            QuizSeeder::class,
            QuestionSeeder::class,
            AnswerSeeder::class,
            QuizSubmissionSeeder::class,
            TemplateSeeder::class
        ]);
    }
}
