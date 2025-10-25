<?php

namespace App\Http\Controllers\Api;

use App\Enums\ProductEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductRequest;
use App\Http\Resources\Product\ProductCollection;
use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use App\Models\Tag;
use App\Traits\Pagination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use Pagination;

    public function index()
    {

        $columns    = [
            'id',
            'thumbnail',
            'name',
            'sku',
            'type',
            'price',
            'sale_price',
            'stock_quantity',
            'stock_status',
            'manage_stock',
            'brand_id',
            'is_featured',
            'published',
            'created_at'
        ];

        $resource   = $this->pagination(Product::query(), $columns,  ['brand']);
        $response   = ProductCollection::make($resource);
        return successResponse("Lấy danh sách thuộc tính thành công.", $response);
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('s');

        $products = Product::query()->when(!empty($searchTerm), function ($subQuery) use ($searchTerm) {
            $subQuery->where('name', 'like', "%{$searchTerm}%");
        })->get();

        return successResponse(data: $products);
    }

    public function store(ProductRequest $request)
    {
        // log_json($request->all());
        // return errorResponse("Tạo mới sản phẩm thành công.");

        return transaction(function () use ($request) {
            $credentials = $request->validated();
            $credentials['manage_stock'] ??= false;
            $credentials['sku'] ??= generateCode('products', 'SP', 10, 'sku');

            foreach (['weight', 'length', 'width', 'height'] as $field) {
                if (isset($credentials[$field])) {
                    $credentials[$field] = str_replace(',', '.', $credentials[$field]);
                }
            }

            $product = Product::create($credentials);

            $product->catalogues()->sync($credentials['catalogue_ids'] ?? []);
            $product->labels()->sync($credentials['label_ids'] ?? []);
            $product->collections()->sync($credentials['collections_ids'] ?? []);
            $product->linkedProducts()->sync($credentials['linked_products'] ?? []);

            $valueIdMap = $this->productAttributes($product, $credentials);
            $this->productVariants($product, $credentials, $valueIdMap);
            $this->productImages($product, $credentials);
            $this->productTags($product, $credentials);

            return errorResponse("Tạo mới sản phẩm thành công.");
        });
    }

    public function update(ProductRequest $request)
    {
        log_json($request->validated());

        return errorResponse("Tạo mới sản phẩm thành công.");
    }


    public function show(Product $product)
    {
        $product->load(['brand:id,name', 'catalogues:id,name', 'attributes.values', 'tags:id,name', 'linkedProducts:id,name,thumbnail', 'collections:id,name', 'labels:id,name', 'variants.attributeValues.productAttribute']);

        return successResponse(data: new ProductResource($product));
    }

    private function productAttributes(Product $product, $credentials)
    {
        $valueIdMap = [];

        foreach ($credentials['allAttrs'] ?? [] as $attr) {

            $attributeId = is_numeric($attr['id']) ? $attr['id'] : null;
            $attributeName = $attr['name'] ?? null;

            $productAttr = $product->attributes()->create([
                'attribute_id' => $attributeId,
                'name'         => $attributeName,
                'is_variant'   => $attr['is_variant'] ?? false,
            ]);

            foreach ($attr['values'] as $value) {
                $pav = $productAttr->values()->create([
                    'attribute_value_id' => is_numeric($value['id']) ? $value['id'] : null,
                    'value'              => $value['name'] ?? null,
                ]);
                if ($attr['is_variant'] === true) {
                    $valueIdMap[$value['name']] = $pav->id;
                }
            }
        }

        return $valueIdMap;
    }

    private function productVariants(Product $product, $credentials, $valueIdMap)
    {
        if ($credentials['type'] === ProductEnum::TYPE_VARIANT) {
            foreach ($credentials['variants'] ?? [] as $variant) {
                $variant['sku'] ??= $product->sku . '-' . strtoupper(Str::slug($variant['name'], '-'));
                $variant['manage_stock'] ??= false;

                // Các trường trọng lượng và kích thước
                foreach (['weight', 'length', 'width', 'height'] as $field) {
                    isset($variant[$field])
                        ? $variant[$field] = str_replace(',', '.', $variant[$field])
                        : $variant[$field] = $product->{$field};
                }

                $pv = $product->variants()->create($variant);

                $pvvIds = [];
                foreach ($variant['values'] as $valName) {
                    if (isset($valueIdMap[$valName])) {
                        $pvvIds[] = $valueIdMap[$valName];
                    }
                }

                $pv->attributeValues()->sync($pvvIds);
            }
        }
    }

    private function productImages(Product $product, $credentials)
    {
        $newImages = $credentials['images'] ?? [];

        // Xoá ảnh không còn trong request
        $product->images()->whereNotIn('path', $newImages)->delete();

        // Thêm ảnh mới nếu chưa tồn tại
        foreach ($newImages as $image) {
            $product->images()->firstOrCreate(['path' => $image]);
        }
    }


    private function productTags(Product $product, $credentials)
    {
        $tagIds = [];

        foreach ($credentials['tag_ids'] ?? [] as $tag) {
            if (is_numeric($tag)) {
                // kiểm tra xem có tồn tại trong bảng tags không
                if (Tag::query()->where('id', $tag)->exists()) {
                    $tagIds[] = (int) $tag;
                }
                // nếu không tồn tại thì bỏ qua
            } elseif (is_string($tag) && trim($tag) !== '') {
                // tạo mới nếu chưa tồn tại
                $newTag = Tag::firstOrCreate(
                    ['name' => trim($tag)],
                    ['slug' => Str::slug($tag), 'published' => true],
                );
                $tagIds[] = $newTag->id;
            }
        }

        if (!empty($tagIds)) {
            $product->tags()->sync($tagIds);
        }
    }
}
