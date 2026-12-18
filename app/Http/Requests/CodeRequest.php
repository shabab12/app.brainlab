<?php

namespace App\Http\Requests;

use App\Rules\CodeExistsRule;
use App\Rules\CodeNotConsumedRule;
use Illuminate\Foundation\Http\FormRequest;

class CodeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'code' => [new CodeNotConsumedRule , new CodeExistsRule]
        ];
    }
}
