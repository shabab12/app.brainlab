<?php

namespace App\Http\Controllers;

use App\Actions\GenerateFourthQuizReportAction;
use App\Actions\GenerateQuizReportAction;
use App\Http\Requests\FourthQuizSubmissionRequest;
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

class FourthQuizSubmissionController extends Controller
{
    private GenerateFourthQuizReportAction $generateFourthQuizReportAction;

    public function __construct(GenerateFourthQuizReportAction $generateFourthQuizReportAction)
    {
        $this->generateFourthQuizReportAction = $generateFourthQuizReportAction;
    }

    public function create($availableQuizId, $quizId, $order): Response
    {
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
            'available_quiz_id' => intval($availableQuizId)
        ])->with('answerSubmissions')->where('available_quiz_id', intval($availableQuizId))->first();


        return Inertia::render('QuizSubmission', [
            'authenticatedUser' => $authenticatedUser,
            'quiz' => $quiz,
            'quizSubmission' => $quizSubmission,
            'questionId' => $question->id,
            'availableQuiz' => $availableQuiz,
            'questionOrder' => $question->order
        ]);
    }

    public function store(FourthQuizSubmissionRequest $request)
    {
        if ($request->has('next') && $request->input('next') == true) {
            $quizSubmission = QuizSubmission::find($request->input('quiz_submission_id'));
            $quiz = Quiz::where('id', $quizSubmission->quiz_id)->with('questions.answers')->first();

            if (AnswerSubmission::where('quiz_submission_id', $quizSubmission->id)->where('question_id', $request->input('questionId'))->count() == 0) {
                $answerSubmission1 = AnswerSubmission::create([
                    'quiz_submission_id' => $quizSubmission->id,
                    'question_id' => $request->input('questionId'),
                    'answer_id' => $request->input('answer1_id'),
                    'most_or_least' => 'most'
                ]);
                $answerSubmission2 = AnswerSubmission::create([
                    'quiz_submission_id' => $quizSubmission->id,
                    'question_id' => $request->input('questionId'),
                    'answer_id' => $request->input('answer2_id'),
                    'most_or_least' => 'least'
                ]);
            } else {
                $answerSubmission1 = AnswerSubmission::where('quiz_submission_id', $quizSubmission->id)
                    ->where('question_id', $request->input('questionId'))
                    ->first();
                if (!is_null($answerSubmission1)) {
                    $answerSubmission1->update([
                        'answer_id' => $request->input('answer1_id'),
                        'most_or_least' => 'most'
                    ]);
                }

                $answerSubmission2 = AnswerSubmission::where('quiz_submission_id', $quizSubmission->id)
                    ->where('question_id', $request->input('questionId'))
                    ->get()->last();
                if (!is_null($answerSubmission2)) {
                    $answerSubmission2->update([
                        'answer_id' => $request->input('answer2_id'),
                        'most_or_least' => 'least'
                    ]);
                }
            }

            $questionOrder = $this->next($answerSubmission1->question_id);



            return redirect()->route('quiz-submission.create', [
                'availableQuizId' => $quizSubmission->available_quiz_id,
                'quizId' => $quiz->id,
                'order' => $questionOrder
            ]);
        }

        if ($request->has('previous') && $request->input('previous') == true) {
            $quizSubmission = QuizSubmission::find($request->input('quiz_submission_id'));
            $quiz = Quiz::where('id', $quizSubmission->quiz_id)->with('questions.answers')->first();

            $quizSubmission->available_quiz_id = $request->input('available_quiz_id');

            if (AnswerSubmission::where('question_id', $request->input('questionId'))->count() == 1) {
                $answerSubmission1 = AnswerSubmission::create([
                    'quiz_submission_id' => $quizSubmission->id,
                    'question_id' => $request->input('questionId'),
                    'answer_id' => $request->input('answer1_id'),
                    'most_or_least' => 'most'
                ]);
                $answerSubmission2 = AnswerSubmission::create([
                    'quiz_submission_id' => $quizSubmission->id,
                    'question_id' => $request->input('questionId'),
                    'answer_id' => $request->input('answer2_id'),
                    'most_or_least' => 'least'
                ]);
            } else {
                $answerSubmission1 = AnswerSubmission::where('quiz_submission_id', $quizSubmission->id)
                    ->where('question_id', $request->input('questionId'))
                    ->first();

                if (!is_null($answerSubmission1)) {
                    $answerSubmission1->update([
                        'answer_id' => $request->input('answer1_id'),
                        'most_or_least' => 'most'
                    ]);
                }

                $answerSubmission2 = AnswerSubmission::where('quiz_submission_id', $quizSubmission->id)
                    ->where('question_id', $request->input('questionId'))
                    ->get()->last();

                if (!is_null($answerSubmission2)) {
                    $answerSubmission2->update([
                        'answer_id' => $request->input('answer2_id'),
                        'most_or_least' => 'least'
                    ]);
                }
            }
            $quizSubmission->save();
            $questionOrder = $this->next($answerSubmission1->question_id);



            return redirect()->route('quiz-submission.create', [
                'availableQuizId' => $quizSubmission->available_quiz_id,
                'quizId' => $quiz->id,
                'order' => $questionOrder

            ]);
        }
        if ($request->has('save') && $request->input('save') == true) {
            $quizSubmission = QuizSubmission::find($request->input('quiz_submission_id'));
            $quizSubmission->available_quiz_id = $request->input('available_quiz_id');
            $quizSubmission->save();

            AnswerSubmission::updateOrCreate([
                'quiz_submission_id' => $quizSubmission->id,
                'question_id' => $request->input('questionId'),
                'answer_id' => $request->input('answer1_id'),
            ], [
                'answer_id' => $request->input('answer1_id'),
                'most_or_least' => 'most'
            ]);
            AnswerSubmission::updateOrCreate([
                'quiz_submission_id' => $quizSubmission->id,
                'question_id' => $request->input('questionId'),
                'answer_id' => $request->input('answer2_id'),
            ], [
                'answer_id' => $request->input('answer2_id'),
                'most_or_least' => 'least'
            ]);
            $quizReport = ($this->generateFourthQuizReportAction)($quizSubmission);
            $quizSubmission->availableQuiz->taken = true;
            $quizSubmission->finished = true;
            $quizSubmission->save();
            $quizSubmission->availableQuiz->save();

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
