<?php

namespace App\Http\Controllers;

use App\Http\Requests\CodeRequest;
use App\Models\Code;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class CodeController extends Controller
{

    public function index(): \Inertia\Response
    {
        return Inertia::render('Code');
    }

    public function store(CodeRequest $request): \Illuminate\Http\RedirectResponse
    {
        $code = Code::where('code' , $request->input('code'))->first();
        $code->consumed = true;
        $code->save();

        foreach ($code->quizzes as $quiz) {
            Auth::user()->availableQuizzes()->create([
                'user_id' => Auth::id(),
                'quiz_id' => $quiz->id,
                'view_results' => $code->view_results,
                'counselor_id' => $code->counselor_id
            ]);
        }
        $message = 'You have successfully redeemed your code!';
        return redirect()->route('dashboard' , ['message' => $message]);
    }
}
