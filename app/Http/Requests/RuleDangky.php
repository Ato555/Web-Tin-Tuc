<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RuleDangky extends FormRequest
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
            'name' =>'required|max:100',
            'email' => 'required|email|ends_with:@gmail.com|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' =>'required|min:8'
        ];
    }

    public function messages(){
        return[
            'name.required' => 'Vui lòng nhập tên',
            'name.max' => 'Bạn nhập quá ký tự cho phép',
            'email.required'=>'Vui lòng nhập email',
            'email.email'=>'Email không hợp lệ',
            'email.ends_with'=>'Bạn nhập sai đuôi email',
            'email.unique' => 'Email đã tồn tại',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải tối thiểu 8 ký tự',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp!',
            'password_confirmation.required' => 'Vui lòng nhập lại mật khẩu',
            'password_confirmation.min' => 'Mật khẩu phải tối thiểu 8 ký tự',

        ];
    }
}
