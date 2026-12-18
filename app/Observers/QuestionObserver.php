<?php

namespace App\Observers;

use App\Models\Answer;
use App\Models\Question;

class QuestionObserver
{
    public function created(Question $question)
    {

        foreach ($question->answers as $answer) {
            dump($answer['attributes']);
            if (array_key_exists('symbol', $answer['attributes'])) {
                Answer::create([
                    'answer' => $answer['attributes']['answer'],
                    'question_id' => $question->id,
                    'symbol_id' => $answer['attributes']['symbol'],
                    'weight' => $answer['attributes']['weight'],
                    'emoji' => array_key_exists('emoji' , $answer['attributes']) ? $answer['attributes']['emoji'] : '',
                ]);
            } else {
                Answer::create([
                    'answer' => $answer['attributes']['answer'],
                    'question_id' => $question->id,
                    'symbol_id' => null,
                    'weight' => $answer['attributes']['weight'],
                ]);
            }
        }
    }
}
