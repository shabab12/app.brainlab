<?php

namespace App\Rules;

use App\Models\Code;
use Illuminate\Contracts\Validation\Rule;

class CodeExistsRule implements Rule
{

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $code = Code::where('code' , $value)->first();
        if (isset($code)) {
            return true;
        }
        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('label.code_does_not_exist');
    }
}
