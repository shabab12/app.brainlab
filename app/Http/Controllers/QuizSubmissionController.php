<?php

namespace App\Http\Controllers;

use App\Actions\GenerateQuizReportAction;
use App\Http\Requests\QuizSubmissionRequest;
use App\Models\AnswerSubmission;
use App\Models\AvailableQuiz;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class QuizSubmissionController extends Controller
{
    private GenerateQuizReportAction $generateQuizReportAction;

    public function __construct(GenerateQuizReportAction $generateQuizReportAction)
    {
        $this->generateQuizReportAction = $generateQuizReportAction;
    }


    public function create($availableQuizId, $quizId, $order): Response
    {
        $skills = [];
        $availableQuiz = AvailableQuiz::where('id', intval($availableQuizId))->first();
        $authenticatedUser = User::where('id', Auth::id())->with('team')->first();
        $quiz = Quiz::where('id', intval($quizId))->with('questions.answers')->first();
        if (!isset($order)) {
            $question = Question::where('quiz_id', $quiz->id)->first();
        } else {
            $question = Question::where('quiz_id', $quiz->id)->where('order', $order)->first();
        }

        $quizSubmission = QuizSubmission::firstOrCreate([
            'user_id' => Auth::id(),
            'quiz_id' => intval($quizId),
            'available_quiz_id' => intval($availableQuizId),
            'finished' => false
        ])->with('answerSubmissions')->where('available_quiz_id', intval($availableQuizId))->first();

        if ($quiz->type->id == 3) {
            $skills = $quizSubmission->answerSubmissions()->with(['answer' , 'question'])->get()
                ->filter(function ($item) use ($quizSubmission) {
                    return $item?->answer?->weight >= $quizSubmission?->quiz?->threshold;
                });

        }

        return Inertia::render('QuizSubmission', [
            'authenticatedUser' => $authenticatedUser,
            'quiz' => $quiz,
            'quizSubmission' => $quizSubmission,
            'questionId' => $question->id,
            'availableQuiz' => $availableQuiz,
            'questionOrder' => $question->order,
            'skills' => $skills,
        ]);
    }

    public function store(QuizSubmissionRequest $request)
    {
        if ($request->input('next') == true) {

            $quizSubmission = QuizSubmission::find($request->input('quiz_submission_id'));
            $quiz = Quiz::where('id', $quizSubmission->quiz_id)->with('questions.answers')->first();

            $answerSubmission = AnswerSubmission::updateOrCreate([
                'quiz_submission_id' => $quizSubmission->id,
                'question_id' => $request->input('questionId')
            ], [
                'answer_id' => $request->input('answer_id'),
            ]);
            $questionOrder = $this->next($answerSubmission->question_id);


            return redirect()->route('quiz-submission.create', [
                'availableQuizId' => $quizSubmission->available_quiz_id,
                'quizId' => $quiz->id,
                'order' => $questionOrder
            ]);
        }

        if ($request->input('previous') == true) {

            $quizSubmission = QuizSubmission::find($request->input('quiz_submission_id'));
            $quiz = Quiz::where('id', $quizSubmission->quiz_id)->with('questions.answers')->first();

            $quizSubmission->available_quiz_id = $request->input('available_quiz_id');

            $answerSubmission = AnswerSubmission::updateOrCreate([
                'quiz_submission_id' => $quizSubmission->id,
                'question_id' => $request->input('questionId')
            ], [
                'answer_id' => $request->input('answer_id'),
            ]);
            $quizSubmission->save();
            $questionOrder = $this->previous($answerSubmission->question_id);



            return redirect()->route('quiz-submission.create', [
                'availableQuizId' => $quizSubmission->available_quiz_id,
                'quizId' => $quiz->id,
                'order' => $questionOrder

            ]);
        }
        if ($request->input('save') == true) {
            $quizSubmission = QuizSubmission::find($request->input('quiz_submission_id'));
            $quizSubmission->available_quiz_id = $request->input('available_quiz_id');
            $quizSubmission->save();

            AnswerSubmission::updateOrCreate([
                'quiz_submission_id' => $quizSubmission->id,
                'question_id' => $request->input('questionId')
            ], [
                'answer_id' => $request->input('answer_id'),
            ]);
            $quizReport = ($this->generateQuizReportAction)($quizSubmission);
            $quizSubmission->availableQuiz->taken = true;
            $quizSubmission->finished = true;
            $quizSubmission->availableQuiz->save();
            $quizSubmission->save();
            if (is_null($quizReport)) {
                return redirect()->route('threshold.not.passed', $quizSubmission->id);
            }
            if ($quizReport->view_results == 0) {
                return redirect()->route('thank-you', $quizSubmission->id);
            }
            return redirect()->route('quiz.reports.show', ['quizReportId' => $quizReport->id]);
        }
    }

    public function next($questionId): int
    {
        $question = Question::where('id', $questionId)->first();

//        $returnedQuestionId = Question::where('order')
        return $question->order + 1;
    }

    public function previous($questionId): int
    {
        $question = Question::where('id', $questionId)->first();
        return $question->order - 1;
    }
}
