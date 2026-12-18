<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FourthQuizSubmissionRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $data = [];
        $default = [
            'quiz_id' => ['required'],
            'quiz_submission_id' => ['required'],
            'available_quiz_id' => ['required'],
            'next' => ['nullable'],
            'previous' => ['nullable']
        ];
        if (request()->has('next') && request()->input('next') == 'true') {
            $data['answer1_id'] = ['required'];
            $data['answer2_id'] = ['required'];
        }
        if(request()->has('previous') && request()->input('previous') == 'true') {
            $data['answer1_id'] = ['nullable'];
            $data['answer2_id'] = ['nullable'];
        }
        $data = array_merge($data, $default);
        return $data;
    }

    public function messages()
    {
        return [
            'answer1_id.required' => 'يجب ان تختار إجابة',
            'answer2_id.required' => 'يجب ان تختار إجابة',
        ];
    }
}
