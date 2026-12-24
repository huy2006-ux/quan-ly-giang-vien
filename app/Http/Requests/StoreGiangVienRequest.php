<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGiangVienRequest extends FormRequest
{
    /**
     * Cho phép gửi yêu cầu (phân quyền sẽ làm ở Bài 6).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Luật kiểm tra dữ liệu.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ho_ten' => 'required|max:100',
            'email' => 'required|email|max:255|unique:giangvien,email',
            'so_dien_thoai' => ['required', 'regex:/^0[0-9]{9}$/'],
            'donvi_id' => 'required|exists:donvi,id',
            'bangcap_id' => 'nullable|exists:bangcap,id',
        ];
    }

    /**
     * Thông báo lỗi tiếng Việt.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'ho_ten.max' => 'Họ và tên không được vượt quá 100 ký tự.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được dùng cho giảng viên khác.',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.regex' => 'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.',
            'donvi_id.required' => 'Vui lòng chọn đơn vị.',
            'donvi_id.exists' => 'Đơn vị đã chọn không tồn tại.',
            'bangcap_id.exists' => 'Bằng cấp đã chọn không tồn tại.',
        ];
    }
}
