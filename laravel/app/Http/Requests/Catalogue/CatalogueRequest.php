<?php

namespace App\Http\Requests\Catalogue;

use Illuminate\Foundation\Http\FormRequest;

class CatalogueRequest extends FormRequest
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
        $id = $this->route('id', null);

        return [
            'name' => "required|string|max:255|unique:catalogues,name,{$id}",
            'slug' => "nullable|string|max:255|unique:catalogues,slug,{$id}",
            'description' => 'nullable|string|max:255',
            'parent_id' => 'nullable|integer|exists:catalogues,id',
            'content' => 'nullable',
            'image' => 'nullable|string|url',
            'banner' => 'nullable|string|url',
            'is_featured' => 'nullable|boolean',
            'published' => 'nullable|boolean',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:400',
        ];
    }

    public function messages()
    {
        return __('request.messages');
    }

    public function attributes(): array
    {
        return [
            'name' => 'Tên danh mục',
            'slug' => 'Slug',
            'description' => 'Mô tả',
            'content' => 'Nội dung',
            'image' => 'Ảnh nổi bật',
            'banner' => 'Banner',
            'seo_title' => 'Tiêu đề SEO',
            'seo_description' => 'Mô tả SEO',
        ];
    }
}
