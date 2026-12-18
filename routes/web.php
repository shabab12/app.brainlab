<?php

use App\Actions\GenerateQuizReportAction;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AcceptInvitationController;
use App\Http\Controllers\CodeController;
use App\Http\Controllers\ConsumeCodeController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownloadDomainReportPdfController;
use App\Http\Controllers\DownloadSymbolReportPdfController;
use App\Http\Controllers\FourthQuizSubmissionController;
use App\Http\Controllers\PublicDashboardController;
use App\Http\Controllers\QuizReportController;
use App\Http\Controllers\QuizSubmissionController;
use App\Http\Controllers\RegisterCodeController;
use App\Http\Controllers\SaveSkillController;
use App\Http\Controllers\ShowQuizController;
use App\Http\Controllers\TakeQuizController;
use App\Http\Controllers\ThankYouController;
use App\Http\Controllers\ThirdQuizController;
use App\Http\Controllers\ThresholdNotPassedController;
use App\Models\QuizSubmission;
use App\Nova\Templates\AboutUs;
use App\Nova\Templates\DashboardTemplate;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Spatie\Browsershot\Browsershot;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


//Route::get('/test-pdf', function () {
//    $file = \Illuminate\Support\Facades\Storage::path('/test.pdf');
//    $pdf = Browsershot::url(url('/'))->savePdf($file);
//
//    return response()->download($file);
//});


Route::group(["middleware" => ["guest"]], function () {
    Route::get('/', [PublicDashboardController::class , 'index'])
        ->template(DashboardTemplate::class)
        ->middleware('loadNovaPage')
        ->name('home.index');

    Route::get('/about-us', [AboutUsController::class , 'index'])->template(AboutUs::class)->name('about-us.index')->middleware('loadNovaPage');

    //Student Registration Routes
    Route::get('/register-code', [RegisterCodeController::class , 'index'])->middleware(['guest'])->name('register.code');
    Route::post('/register-code', [RegisterCodeController::class , 'store'])->name('register.code.store');
    // New design: styled entry point that signs counselors in through Nova's own login.
    Route::get('/counselor-login', fn () => Inertia::render('Auth/CounselorLogin', ['novaPath' => config('nova.path')]))->name('counselor.login');
    Route::get('/login-choice', fn () => Inertia::render('Auth/LoginChoice'))->name('login.choice');

    //Counselor Or Admin Registration Routes
    Route::middleware('invitable')->get('/accept-invitation', [AcceptInvitationController::class , 'acceptInvitation'])
        ->name('accept-invitation.create');
    Route::post('/accept-invitation', [AcceptInvitationController::class , 'store'])
        ->name('accept-invitation.store');
});

Route::group(["middleware" => ["auth:sanctum" , "quiz.invitation.consumed"]], function () {
    Route::get('/codes', [CodeController::class , 'index'])->name('codes.index');
    Route::get('/home', [DashboardController::class , 'index'])->name('dashboard');
    Route::get('/take-quiz/{availableQuizId}', [TakeQuizController::class , 'show'])->name('take-quiz.show');

    Route::get('/contact-us', [ContactUsController::class , 'index'])->name('contact-us.index');
    Route::post('/contact-us', [ContactUsController::class , 'store'])->name('contact-us.store');
    Route::get('/available-quiz/{availableQuizId}/quiz-submission/{quizId}/question/{order}', [QuizSubmissionController::class , 'create'])
        ->name('quiz-submission.create')->middleware('hasAvailableQuizzes');

    Route::post('/quiz-submission', [QuizSubmissionController::class , 'store'])
        ->name('quiz-submission.store');
    Route::post('/quiz-submission/fourth', [FourthQuizSubmissionController::class , 'store'])
        ->name('quiz-submission.fourth.store');
    Route::post('/quiz-submission/third', [ThirdQuizController::class , 'store'])
        ->name('quiz-submission.third.store');

    Route::post('save-skill', [SaveSkillController::class , 'store'])->name('save-skill.store');

    Route::get('/quiz-reports', [QuizReportController::class , 'index'])->name('quiz.reports.index');

    Route::get('quiz-reports/{quizReportId}', [QuizReportController::class , 'show'])->name('quiz.reports.show');

    Route::get('/thank-you/{quizSubmissionId}', [ThankYouController::class , 'index'])->name('thank-you');

    Route::get('/not-enough-threshold/{quizSubmissionId}', [ThresholdNotPassedController::class , 'index'])->name('threshold.not.passed');
    Route::get('/too-many-skills', function () {
        return Inertia::render('TooManySkills', ['message' =>
            'شكراً لجهدكم الخاص في أخذ المقياس .. لم يتمكن النظام من تحديد مهارتكم بشكل صحيح, لكن يمكنك الاطلاع على التقرير الخاص بكم.'
        ]);
    })->name('too.many.skills');

    Route::post('/codes', [ConsumeCodeController::class , 'store'])->name('codes.store');

    Route::get('/download/symbol-report/{reportId}', DownloadSymbolReportPdfController::class)->name('download.pdf');
    Route::get('/download/domain-report/{reportId}', DownloadDomainReportPdfController::class)->name('download.pdf');
});

Route::get('/show-quiz/{quizReport}', [ShowQuizController::class , 'show'])->middleware('signed:relative')->name('quiz.report.show');
