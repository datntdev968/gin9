<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brand\BrandRequest;
use App\Http\Resources\Brand\BrandCollection;
use App\Http\Resources\Brand\BrandResource;
use App\Models\Brand;
use App\Traits\Pagination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    use Pagination;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $mode = $request->query('mode') == 'all';

        $columns = ['id', 'created_by', 'code', 'name', 'logo', 'website_url', 'is_featured', 'published', 'created_at'];

        $resource = $this->pagination(columns: $columns, query: Brand::query(), all: $mode);

        $response = new BrandCollection($resource);

        return successResponse("Lấy danh sách thương hiệu thành công.", $response);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BrandRequest $request)
    {
        return transaction(function () use ($request) {

            $credentials = $request->validated();

            $credentials['published'] ??= 1;
            $credentials['code'] = generateCode('brands', 'TH');
            $credentials['slug'] ??= Str::slug($credentials['name']);

            $brand = Brand::create($credentials);

            return successResponse("Tạo mới thương hiệu thành công.", new BrandResource($brand));
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $brand = Brand::findOrFail($id);

        $response = new BrandResource($brand);

        return successResponse("Lấy thông tin thương hiệu thành công.", $response);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BrandRequest $request, Brand $brand)
    {
        return transaction(function () use ($request, $brand) {

            $credentials = $request->validated();

            $credentials['slug'] ??= Str::slug($credentials['name']);

            $brand->update($credentials);

            $brand->refresh(); // Cập nhật bản ghi từ DB sau khi update

            return successResponse(
                message: "Cập nhật thương hiệu thành công.",
                data: $brand
            );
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
