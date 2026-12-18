<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'email' => ['required'],
            'phone' => ['nullable'],
            'message' => ['required']
        ];
    }

    public function messages()
    {
        return [
          'first_name.required' => 'حقل الإسم الأول مطلوب',
          'last_name.required' => 'حقل إسم العائلة مطلوب',
          'email.required' => 'حقل البريد الإلكتروني مطلوب',
          'message.required' => 'حقل الرسالة مطلوب'
        ];
    }
}
