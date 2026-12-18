<?php

namespace Tests\Models;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AnswerTest extends TestCase
{

    use RefreshDatabase;
    use  WithFaker;

    public function test_an_answer_belongs_to_a_question()
    {
        $question = factory(Question::class)->create();
        $answer = factory(Answer::class)->create(['question_id' => $question->id]);

        $this->assertInstanceOf(Question::class , $answer->question);
    }
}
