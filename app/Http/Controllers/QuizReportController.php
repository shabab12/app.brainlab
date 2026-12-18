<?php

namespace App\Http\Controllers;

use App\Actions\GenerateReportCountAction;
use App\Models\QuizReport;
use App\Models\Skill;
use Inertia\Inertia;

class QuizReportController extends Controller
{
    private GenerateReportCountAction $generateReportCountAction;

    public function __construct(GenerateReportCountAction $generateReportCountAction)
    {
        $this->generateReportCountAction = $generateReportCountAction;
    }

    public function index(): \Inertia\Response
    {
        $user = auth()->user()->load('counselor');

        $quizReports = $user->
        quizReports()->whereNotNull('quiz_id')
            ->where('view_results', '!=', 0)
            ->with(['symbolReport', 'domainReport', 'skillReport', 'quiz'])
            ->get();
        return Inertia::render('QuizReports', ['user' => $user, 'quizReports' => $quizReports]);
    }

    public function show($quizReportId): \Inertia\Response
    {
        $user = auth()->user();
        $quizReport = QuizReport::where('id', intval($quizReportId))->with(['symbolReport', 'domainReport', 'skillReport', 'quiz.type'])->first();

        $skills = null;
        $skillsJson = null;

        if ($quizReport->quiz->type->id == 3) { // Should collect json
            $skillsJson = collect($quizReport->quizSubmission->skill_json);
        }
        if (!is_null($skillsJson)) {
            $skills = $skillsJson->map(function ($skill) {
                return $skill['question']['skill_id'];
            });
            $skills = Skill::whereIn('id', $skills)->get();
        }
        $analaytics = ($this->generateReportCountAction)($quizReport);
        $questionCount = $quizReport?->quizSubmission?->answerSubmissions?->count();
        return Inertia::render('SingleQuizReport', [
            'user' => $user,
            'quizReport' => $quizReport,
            'analaytics' => $analaytics,
            'skills' => $skills,
            'questionCount' => $questionCount
        ]);
    }
}
