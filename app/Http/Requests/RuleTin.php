<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RuleTin extends FormRequest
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
            'img' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'ngaydang' => 'nullable|date',
            'noidung' => 'required|string',
            'tomtat' => 'required|string|max:500',
            'loaitin_id' => 'required|exists:loaitin,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên tin.',
            'name.max' => 'Tên tin không được vượt quá 255 ký tự.',

            'img.image' => 'File tải lên phải là hình ảnh.',
            'img.mimes' => 'Ảnh chỉ chấp nhận các định dạng: jpeg, png, jpg, gif, svg.',
            'img.max' => 'Ảnh không được vượt quá 2MB.',

            'ngaydang.date' => 'Ngày đăng phải đúng định dạng ngày.',

            'noidung.required' => 'Vui lòng nhập nội dung.',

            'tomtat.required' => 'Vui lòng nhập tóm tắt.',
            'tomtat.max' => 'Tóm tắt không được vượt quá 500 ký tự.',

            'loaitin_id.required' => 'Vui lòng chọn loại tin.',
            'loaitin_id.exists' => 'Loại tin đã chọn không hợp lệ.',
        ];
    }

    // public function getValidatorInstance()
    // {
    //     $validator = parent::getValidatorInstance();
    //     // Nếu không có ngày đăng, tự động điền ngày hiện tại
    //     if (!$this->input('ngaydang')) {
    //         $this->merge([
    //             'ngaydang' => now()->toDateTimeString(),
    //         ]);
    //     }
    //     return $validator;
    // }
}
