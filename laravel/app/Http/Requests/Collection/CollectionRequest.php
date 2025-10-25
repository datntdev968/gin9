<?php

namespace App\Http\Requests\Collection;

use Illuminate\Foundation\Http\FormRequest;

class CollectionRequest extends FormRequest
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
        $id = $this->route('collection')->id ?? null;

        return [
            'name' => "required|string|max:255|unique:collections,name,{$id}",
            'published' => 'required|in:0,1',
            'is_featured' => 'required|boolean',
            'sort_order' => 'nullable|numeric',
            'image' => 'nullable|string|url',
            'description' => 'nullable|string|max:400',
        ];
    }

    public function messages()
    {
        return __('request.messages');
    }

    public function attributes()
    {
        return [
            'name' => 'Tên bộ sưu tập',
            'published' => 'Trạng thái',
            'is_featured' => 'Nổi bật',
            'sort_order' => 'Thứ tự hiển thị',
            'image' => 'Hình ảnh',
            'description' => 'Mô tả'
        ];
    }
}
