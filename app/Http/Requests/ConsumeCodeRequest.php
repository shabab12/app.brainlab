<?php

namespace App\Http\Requests;

use App\Rules\CodeExistsRule;
use App\Rules\CodeNotConsumedRule;
use Illuminate\Foundation\Http\FormRequest;

class ConsumeCodeRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'code' => [new CodeNotConsumedRule , new CodeExistsRule]
        ];
    }
}
