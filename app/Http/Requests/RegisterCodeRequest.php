<?php

namespace App\Http\Requests;

use App\Rules\CodeExistsRule;
use App\Rules\CodeNotConsumedRule;
use Illuminate\Foundation\Http\FormRequest;
use Laravel\Fortify\Rules\Password;
use Laravel\Jetstream\Jetstream;

class RegisterCodeRequest extends FormRequest
{


    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', new Password, 'confirmed'],
            'phone' =>[
                'required',
            ],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
            'role' => ['nullable'],
            'code' => [new CodeNotConsumedRule , new CodeExistsRule]
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'حقل الإسم مطلوب',
            'email.required' => 'حقل البريد الإلكتروني مطلوب',
            'password.required' => 'حقل كلمة السر مطلوب',
            'password.confirmed' => 'كلمة السر لا تتطابق مع التأكيد',
            'terms.required' => 'يجب الموافقة على الأحكام و الشروط و سياسة الخصوصية',
            'terms.accepted' => 'يجب الموافقة على الأحكام و الشروط و سياسة الخصوصية',
            'phone.required' => 'حقل الهاتف مطلوب',
        ];
    }
}
