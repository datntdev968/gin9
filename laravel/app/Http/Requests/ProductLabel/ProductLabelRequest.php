<?php

namespace App\Http\Requests\ProductLabel;

use Illuminate\Foundation\Http\FormRequest;

class ProductLabelRequest extends FormRequest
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
        $id = $this->route('label')->id ?? null;

        return [
            'name' => "required|string|max:255|unique:labels,name,{$id}",
            'background_color' => 'nullable|string',
            'text_color' => 'nullable|string',
            'icon' => 'nullable|string|url',
            'published' => 'required|in:0,1',
        ];
    }

    public function messages()
    {
        return __('request.messages');
    }

    public function attributes()
    {
        return [
            'name' => 'Tên nhãn',
            'published' => 'Trạng thái',
            'icon' => 'Biểu tượng',
        ];
    }
}
