<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Cho phép gửi form
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mục 6: Điền rules() đầy đủ hơn
     */
    public function rules(): array
    {
        return [
            'title'   => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10',
            // Nếu form của bạn có ô chọn danh mục (category_id), bạn có thể mở dòng dưới ra:
            // 'category_id' => 'required|exists:categories,id',
        ];
    }

    /**
     * Mục 7: Điền messages() với thông báo lỗi bằng TIẾNG VIỆT
     */
    public function messages(): array
    {
        return [
            // Lỗi của ô Tiêu đề (title)
            'title.required' => 'Tiêu đề bài viết không được để trống!',
            'title.min'      => 'Tiêu đề ngắn quá, phải nhập ít nhất :min ký tự nè.',
            'title.max'      => 'Tiêu đề dài quá rồi, tối đa chỉ được :max ký tự thôi.',

            // Lỗi của ô Nội dung (content)
            'content.required' => 'Nội dung bài viết bắt buộc phải nhập !',
            'content.min'      => 'Nội dung phải dài một chút, ít nhất :min ký tự nha.',
            
            // Lỗi của ô danh mục (nếu có dùng)
            'category_id.required' => 'Vui lòng chọn một danh mục bài viết.',
            'category_id.exists'   => 'Danh mục bạn chọn không hợp lệ trên hệ thống.',
        ];
    }
}