<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RuleLoaitin extends FormRequest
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
            'name' => 'required|string|max:255',
            'danhmuc' => 'required|in:Thời sự,Công nghệ,Khoa học,Thể thao,Giải trí,Pháp luật,Giáo dục,Đời sống'
        ];
    }

    public function messages(){
        return[
            'name.required' => 'Vui lòng nhập tên',
            'name.max' => 'Bạn nhập quá ký tự cho phép',
            'danhmuc.required' => 'Vui lòng nhập tên',
            'danhmuc.in' => 'Danh mục không hợp lệ',
        ];
    }
}
