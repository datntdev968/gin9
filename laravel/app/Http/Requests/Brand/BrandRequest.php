<?php

namespace App\Http\Requests\Brand;

use Illuminate\Foundation\Http\FormRequest;

class BrandRequest extends FormRequest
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
        $id = $this->route('brand')->id ?? null;

        return [
            'name' => "required|string|max:255|unique:brands,name,{$id}",
            'slug' => "nullable|string|max:255|unique:brands,slug,{$id}",
            'website_url' => 'nullable|url|max:255',
            'description' => 'nullable|string|max:500',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
            'published' => 'nullable|boolean',
            'logo' => 'nullable|string|url'
        ];
    }

    public function messages()
    {
        return __('request.messages');
    }

    public function attributes()
    {
        return [
            'name' => 'Tên thương hiệu',
            'slug' => 'Đường dẫn',
            'website_url' => 'URL trang web',
            'description' => 'Mô tả',
            'seo_title' => 'Tiêu đề SEO',
            'seo_description' => 'Mô tả SEO',
            'is_featured' => 'Nổi bật',
            'published' => 'Đã xuất bản',
            'logo' => 'Logo'
        ];
    }
}
