<?php

namespace App\Http\Middleware;

use App\Models\QuizInvitation;
use Closure;
use Illuminate\Http\Request;

class ConsumeQuizInvitationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $quizInvitations = QuizInvitation::where('email', $request->user()->email)->where('is_consumed' , 'false')->get();

        foreach ($quizInvitations as $quizInvitation) {
            foreach ($quizInvitation->quizzes as $quiz) {
                $request->user()->availableQuizzes()->create([
                    'user_id' => $request->user()->id,
                    'quiz_id' => $quiz->id,
                    'view_results' => $quizInvitation->view_results,
                    'counselor_id' => $quizInvitation->counselor_id
                ]);
                $quizInvitation->update([
                    'is_consumed' => true
                ]);
            }
        }
        return $next($request);
    }
}
