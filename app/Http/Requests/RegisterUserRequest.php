<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed', // يجب أن يكون هناك حقل password_confirmation
            'phone_number' => 'nullable|unique:users,phone_number',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'الاسم مطلوب!',
            'name.string' => 'الاسم يجب أن يكون نصًا.',
            'name.max' => 'الاسم لا يمكن أن يزيد عن 255 حرفًا.',

            'email.required' => 'البريد الإلكتروني مطلوب!',
            'email.email' => 'يجب أن يكون البريد الإلكتروني صالحًا.',
            'email.unique' => 'البريد الإلكتروني مستخدم مسبقًا.',

            'password.required' => 'كلمة المرور مطلوبة!',
            'password.string' => 'كلمة المرور يجب أن تكون نصًا.',
            'password.min' => 'كلمة المرور يجب أن تحتوي على 8 أحرف على الأقل.',
            'password.confirmed' => 'كلمة المرور غير مطابقة لتأكيدها.',

            'phone_number.unique' => 'رقم الهاتف مستخدم مسبقًا.',
        ];
    }
}
