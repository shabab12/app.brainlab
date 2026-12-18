<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveSkillRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'chosenSkills' => ['min:1' , 'max:5'],
            'quiz_submission_id' => ['required' , 'integer'],
        ];
    }
}
