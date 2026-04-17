<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RuleDangnhap extends FormRequest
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
            'email' => 'required|email|ends_with:@gmail.com',
            'password' => 'required|min:8'
        ];
    }

    public function messages(){
        return[
            'email.required'=>'Vui lòng nhập email',
            'email.email'=>'Email không hợp lệ',
            'email.ends_with'=>'Bạn nhập sai đuôi email',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải tối thiểu 8 ký tự'
        ];
    }
}
