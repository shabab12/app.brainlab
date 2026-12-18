<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveSkillRequest;
use App\Models\QuizSubmission;
use Illuminate\Http\Request;

class SaveSkillController extends Controller
{
    public function store(SaveSkillRequest $request)
    {
        $quizSubmission = QuizSubmission::where('id', $request->input('quiz_submission_id'))->first();

        $quizSubmission->update([
           'skill_json' => $request->input('chosenSkills'),
        ]);

        return response()->json([
            'message' => 'success'
        ]);
//        return redirect()->back();
    }
}
