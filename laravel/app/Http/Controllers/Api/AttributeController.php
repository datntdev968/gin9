<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attribute\AttributeRequest;
use App\Http\Resources\Attribute\AttributeCollection;
use App\Http\Resources\Attribute\AttributeResource;
use App\Models\Attribute;
use App\Traits\Pagination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AttributeController extends Controller
{
    use Pagination;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $mode = $request->query('mode', 'paginate') === 'all';

        $columns    = ['id', 'name', 'slug', 'filter_type', 'is_filterable', 'sort_order', 'published', 'created_at'];
        $resource   = $this->pagination(query: Attribute::query(), columns: $columns, relations: ['values'], all: $mode);
        $response   = AttributeCollection::make($resource);
        return successResponse("Lấy danh sách thuộc tính thành công.", $response);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AttributeRequest $request)
    {
        return transaction(function () use ($request) {
            $credentials = $request->validated();

            $credentials['slug'] = Str::slug($credentials['name']);

            $attribute = Attribute::create($credentials);

            foreach ($credentials['values'] ?? [] as $value) {
                $attribute->values()->create($value);
            }

            return successResponse(message: "Tạo mới thuộc tính thành công.", code: 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Attribute $attribute)
    {
        $attribute->load(['values']);

        $response = new AttributeResource($attribute);

        return successResponse("Lấy thông tin thuộc tính thành công.", $response);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AttributeRequest $request, Attribute $attribute)
    {
        return transaction(function () use ($request, $attribute) {
            $credentials = $request->validated();
            $credentials['slug'] = Str::slug($credentials['name']);

            // Cập nhật thuộc tính chính
            $attribute->update($credentials);

            // Danh sách giá trị mới từ request
            $newValues = collect($credentials['values'] ?? []);

            // Lấy danh sách id hiện tại trong DB
            $existingIds = $attribute->values()->pluck('id')->toArray();

            // Ids được giữ lại (update hoặc insert)
            $keptIds = [];

            foreach ($newValues as $valueData) {
                if (!empty($valueData['id']) && in_array($valueData['id'], $existingIds)) {
                    // 👉 update nếu có id trong DB
                    $attribute->values()->where('id', $valueData['id'])->update($valueData);
                    $keptIds[] = $valueData['id'];
                } else {
                    // 👉 tạo mới nếu không có id
                    $new = $attribute->values()->create($valueData);
                    $keptIds[] = $new->id;
                }
            }

            // 👉 Xóa những value không còn trong payload
            $attribute->values()
                ->whereNotIn('id', $keptIds)
                ->delete();

            return successResponse("Cập nhật thuộc tính thành công.");
        });
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
