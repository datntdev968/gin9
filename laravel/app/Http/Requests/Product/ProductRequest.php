<?php

namespace App\Http\Requests\Product;

use App\Enums\ProductEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
        $id                                 = $this->route('product') ?? null;
        $type                               = $this->input('type');

        return [
            'brand_id'                      => 'required|exists:brands,id',
            'name'                          => 'required|max:255|unique:products,name,' . $id,
            'slug'                          => 'nullable|max:255|unique:products,slug,' . $id,
            'excerpt'                       => 'nullable|max:400',
            'type'                          => 'required|in:simple,variant',
            'price'                         => $type === ProductEnum::TYPE_SIMPLE ? 'required' : 'nullable' . '|numeric|min:0',
            'sale_price'                    => 'nullable|numeric|lt:price|min:0',
            'sale_start_date'               => 'nullable|date_format:d-m-Y H:i',
            'sale_end_date'                 => 'nullable|date_format:d-m-Y H:i|after_or_equal:sale_start_date',
            'thumbnail'                     => 'nullable|url|max:255',
            'is_featured'                   => 'nullable|boolean',
            'description'                   => 'nullable',
            'meta_title'                    => 'nullable|max:255',
            'meta_description'              => 'nullable|max:400',
            'published'                     => 'required|in:0,1',
            'max_per_order'                 => 'nullable|numeric|min:0',
            'catalogue_ids'                 => 'required|array|min:1',
            'catalogue_ids.*'               => 'numeric|exists:catalogues,id',
            'collections_ids'               => 'nullable|array',
            'collections_ids.*'             => 'numeric|exists:collections,id',
            'label_ids'                     => 'nullable|array',
            'label_ids.*'                   => 'numeric|exists:labels,id',
            'sku'                           => 'nullable|max:255',
            'gtin'                          => 'nullable|max:20',
            'stock_status'                  => 'nullable|in:in_stock,out_of_stock,pre_order',
            'stock_quantity'                => 'nullable|numeric|min:0',
            'low_stock_threshold'           => 'nullable|numeric|min:0',
            'manage_stock'                  => 'nullable|boolean',
            'weight' => [
                'nullable',
                'regex:/^\d+([.,]\d+)?$/'
            ],
            'length' => [
                'nullable',
                'regex:/^\d+([.,]\d+)?$/'
            ],
            'width' => [
                'nullable',
                'regex:/^\d+([.,]\d+)?$/'
            ],
            'height' => [
                'nullable',
                'regex:/^\d+([.,]\d+)?$/'
            ],

            'linked_product_relation'       => 'nullable|in:cross_sell,up_sell,related',
            'linked_products'               => 'nullable|array',
            'linked_products.*'             => 'numeric|exists:products,id',
            'images'                        => 'nullable|array',
            'images.*'                      => 'string|url|max:255',
            'tag_ids'                       => 'nullable|array',
            'tag_ids.*' => [
                function ($attribute, $value, $fail) {
                    // Nếu là số
                    if (is_numeric($value)) {
                        if (!\App\Models\Tag::where('id', $value)->exists()) {
                            $fail("Tag ID $value không tồn tại.");
                        }
                    }
                    // Nếu là string
                    elseif (!is_string($value) || strlen($value) > 255) {
                        $fail("Tag '$value' phải là chuỗi tối đa 255 ký tự.");
                    }
                },
            ],

            // Non-variant attributes
            'allAttrs'                   => 'nullable|array',
            'allAttrs.*'                 => 'array',

            // Giá trị của allAttrs
            'allAttrs.*.id'              => 'required', // key của thuộc tính (không validate kiểu vì có thể số hoặc string)
            'allAttrs.*.name'            => 'required|string|max:255', // tên thuộc tính
            'allAttrs.*.is_variant'      => 'required|boolean',

            // Mảng values bên trong
            'allAttrs.*.values'          => 'required|array|min:1',
            'allAttrs.*.values.*.id' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (is_numeric($value)) {
                        // Nếu là số, check tồn tại trong DB
                        if (!DB::table('attribute_values')->where('id', $value)->exists()) {
                            $fail("Giá trị {$value} không tồn tại trong attribute_values.");
                        }
                    } else {
                        // Nếu là chuỗi, chỉ check kiểu và độ dài
                        if (!is_string($value) || strlen($value) > 255) {
                            $fail("{$attribute} phải là chuỗi ký tự tối đa 255.");
                        }
                    }
                },
            ],
            'allAttrs.*.values.*.name'   => 'required|string|max:255',

            'variants' => 'nullable|array|min:1',

            'variants.*.id' => 'nullable|integer|exists:product_variants,id',
            'variants.*.name' => 'required',
            'variants.*.values' => 'required|array',
            'variants.*.values.*' => 'required|string|max:255',
            'variants.*.sku' => [
                'nullable',
                'max:255',
                'distinct', // không cho trùng nhau trong cùng 1 request
                function ($attribute, $value, $fail) {
                    $index = explode('.', $attribute)[1]; // lấy index: variants.0.sku
                    $variantId = request("variants.$index.id"); // lấy id biến thể

                    // Nếu có id thì bỏ qua chính biến thể đó khi update
                    $rule = Rule::unique('product_variants', 'sku');
                    if ($variantId) {
                        $rule = $rule->ignore($variantId);
                    }

                    // Gọi rule unique để kiểm tra
                    $validator = validator(
                        ['sku' => $value],
                        ['sku' => $rule]
                    );

                    if ($validator->fails()) {
                        $fail("Mã SKU [$value] đã tồn tại trong hệ thống.");
                    }
                },
            ],
            'variants.*.gtin' => 'nullable|max:20',
            'variants.*.description' => 'nullable|max:255',
            'variants.*.thumbnail' => 'nullable|url|max:255',
            'variants.*.published' => 'nullable',
            'variants.*.manage_stock' => 'nullable',
            'variants.*.price'    =>  'required|numeric|min:0',
            'variants.*.sale_price' => 'nullable|numeric|min:0',
            'variants.*.weight' => [
                'nullable',
                'regex:/^\d+([.,]\d+)?$/'
            ],
            'variants.*.length' => [
                'nullable',
                'regex:/^\d+([.,]\d+)?$/'
            ],
            'variants.*.width' => [
                'nullable',
                'regex:/^\d+([.,]\d+)?$/'
            ],
            'variants.*.height' => [
                'nullable',
                'regex:/^\d+([.,]\d+)?$/'
            ],
            'variants.*.is_default' => 'required|boolean',
            'variants.*.stock_quantity' => 'nullable|numeric|min:0',
            'variants.*.low_stock_threshold' => 'nullable|numeric|min:0',
            'variants.*.sale_start_date'   => 'nullable|date_format:d-m-Y H:i',
            'variants.*.sale_end_date'    => 'nullable|date_format:d-m-Y H:i|after_or_equal:sale_start_date',

        ];
    }

    public function messages()
    {
        return __('request.messages');
    }

    public function attributes(): array
    {
        return [
            'name'                          => 'Tên sản phẩm',
            'brand_id'                      => 'Thương hiệu',
            'catalogue_ids'                 => 'Danh mục'
        ];
    }
}
