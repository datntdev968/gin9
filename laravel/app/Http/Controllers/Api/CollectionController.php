<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Collection\CollectionRequest;
use App\Http\Resources\Collection\CollectionCollection;
use App\Http\Resources\Collection\CollectionResource;
use App\Models\Collection;
use App\Traits\Pagination;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    use Pagination;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $columns    = [
            'id',
            'name',
            'slug',
            'description',
            'is_featured',
            'image',
            'sort_order',
            'published',
            'created_at'
        ];

        $mode = $request->query('mode') == 'all';

        $resource   = $this->pagination(Collection::query(), $columns, all: $mode);
        $response   = CollectionCollection::make($resource);
        return successResponse("Lấy danh sách bộ sưu tập thành công.", $response);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CollectionRequest $request)
    {
        return transaction(function () use ($request) {
            $credentials = $request->validated();

            Collection::create($credentials);

            return successResponse(message: "Tạo mới bộ sưu tập thành công.", code: 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Collection $collection)
    {
        $response = new CollectionResource($collection);

        return successResponse("Lấy thông tin bộ sưu tập thành công.", $response);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CollectionRequest $request, Collection $collection)
    {
        return transaction(function () use ($request, $collection) {

            $credentials = $request->validated();

            $collection->update($credentials);

            return successResponse("Lưu thay đổi thành công.");
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function list()
    {
        $collections = Collection::query()->isPublish()->latest()->get()->map(fn($collection) => [
            'label' => $collection->name,
            'value' => $collection->id
        ]);

        return successResponse(data: $collections);
    }
}
