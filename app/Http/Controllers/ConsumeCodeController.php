<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsumeCodeRequest;
use App\Models\Code;
use Illuminate\Http\RedirectResponse;

class ConsumeCodeController extends Controller
{
    public function store(ConsumeCodeRequest $request): RedirectResponse
    {
        $code = Code::where('code', $request->input('code'))->first();
        $code->consumed = true;
        $code->save();
        $user = auth()->user();
        $user->code_id = $code->id;
        $user->save();

        foreach ($code->quizzes as $quiz) {
            $user->availableQuizzes()->create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'view_results' => $code->view_results,
                'counselor_id' => $code->counselor_id
            ]);
        }
        return redirect()->route('dashboard');
    }
}
