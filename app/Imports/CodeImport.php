<?php

namespace App\Imports;

use App\Models\Code;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;

class CodeImport implements ToModel
{
    protected $counselorId;
    protected $counselorEmail;
    protected $viewResults;
    protected $quizzes;

    public function __construct($counselorId , $counselorEmail , $viewResults ,$quizzes)
    {
        $this->counselorId = $counselorId;
        $this->counselorEmail = $counselorEmail;
        $this->viewResults = $viewResults;
        $this->quizzes = $quizzes;
    }

    public function model(array $row)
    {
        $code = Code::create([
            'code' => $row[0],
            'counselor_id' => $this->counselorId,
            'counselor_email' => $this->counselorEmail,
            'view_results' => $this->viewResults
        ]);

        $code->quizzes()->attach($this->quizzes);

        return $code;
    }
}
