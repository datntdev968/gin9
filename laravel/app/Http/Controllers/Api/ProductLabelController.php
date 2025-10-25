<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductLabel\ProductLabelRequest;
use App\Http\Resources\Label\LabelCollection;
use App\Http\Resources\Label\LabelResource;
use App\Models\Label;
use App\Traits\Pagination;
use Illuminate\Http\Request;

class ProductLabelController extends Controller
{
    use Pagination;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $columns = [
            'id',
            'name',
            'slug',
            'background_color',
            'text_color',
            'icon',
            'published',
            'created_at'
        ];

        $mode = $request->query('mode') == 'all';

        $resource = $this->pagination(Label::query(), $columns, all: $mode);
        $response = LabelCollection::make($resource);
        return successResponse("Lấy danh sách nhãn thành công.", $response);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductLabelRequest $request)
    {
        return transaction(function () use ($request) {
            Label::create($request->validated());

            return successResponse(message: "Tạo mới nhãn thành công.", code: 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Label $label)
    {
        $response = new LabelResource($label);

        return successResponse(data: $response);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductLabelRequest $request, Label $label)
    {
        return transaction(function () use ($request, $label) {
            $label->update($request->validated());

            return successResponse(message: "Lưu thay đổi thành công.");
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Label $label)
    {
        //
    }
}
