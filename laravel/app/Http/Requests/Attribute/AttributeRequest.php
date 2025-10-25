<?php

namespace App\Http\Requests\Attribute;

use Illuminate\Foundation\Http\FormRequest;

class AttributeRequest extends FormRequest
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
        $id = $this->route('attribute')->id ?? null;

        return [
            'name' => "required|string|max:255|unique:attributes,name,{$id}",
            'values' => 'nullable|array',
            'values.*.value' => 'required|string|max:255',
            'values.*.is_default' => 'nullable|boolean',
            'values.*.sort_order' => 'nullable|numeric',
            'filter_type' => 'required|in:select,checkbox,radio',
            'published' => 'required|in:0,1',
            'is_filterable' => 'required|boolean',
            'sort_order' => 'nullable|numeric'
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $values = $this->input('values', []);
            $onlyValues = array_column($values, 'value');

            if (count($onlyValues) !== count(array_unique($onlyValues))) {
                $validator->errors()->add('values', 'Các giá trị không được trùng nhau trong cùng một thuộc tính.');
            }
        });
    }

    public function messages()
    {
        return __('request.messages');
    }

    public function attributes()
    {
        return [
            'name' => 'Tên thuộc tính',
            'values' => 'Danh sách giá trị',
            'values.*.value' => 'Giá trị thuộc tính',
            'values.*.is_default' => 'Giá trị mặc định',
            'values.*.sort_order' => 'Thứ tự giá trị',
            'filter_type' => 'Kiểu lọc',
            'published' => 'Trạng thái hiển thị',
            'is_filterable' => 'Có thể lọc',
            'sort_order' => 'Thứ tự hiển thị',
        ];
    }
}
