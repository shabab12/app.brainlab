<?php

namespace App\Rules;

use App\Models\Code;
use Illuminate\Contracts\Validation\Rule;

class CodeNotConsumedRule implements Rule
{

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $code = Code::where('code' , $value)->first();

        if (isset($code)) {
            return !$code->consumed;
        }
        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return __('label.code_consumed');
    }
}
