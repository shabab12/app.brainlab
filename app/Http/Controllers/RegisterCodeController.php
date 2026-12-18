<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterCodeRequest;
use App\Models\Code;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class RegisterCodeController extends Controller
{
    public function index(): \Inertia\Response
    {
        return Inertia::render('Auth/CodeRegister');
    }

    public function store(RegisterCodeRequest $request)
    {
        $data = $request->validated();
        $code = Code::where('code', $data['code'])->first();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'phone' => $data['phone'],
            'team_id' => $code->counselor->team_id,
            'counselor_id' => $code->counselor_id,
            'code_id' => $code->id
        ]);
        $code->consumed = true;
        $code->save();
        foreach ($code->quizzes as $quiz) {
            $user->availableQuizzes()->create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'view_results' => $code->view_results,
                'counselor_id' => $code->counselor_id
            ]);
        }
        Auth::login($user);

        return redirect()->route('dashboard');

    }
}
