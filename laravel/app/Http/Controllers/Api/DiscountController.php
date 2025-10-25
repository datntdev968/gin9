<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Discount\DiscountCollection;
use App\Models\Discount;
use App\Traits\Pagination;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    use Pagination;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $columns = ['id', 'code', 'name', 'description', 'type', 'discount_value', 'max_discount_value', 'min_order_value', 'usage_limit', 'usage_limit_per_user', 'applies_to', 'start_date', 'end_date', 'published', 'created_at'];
        $parameters = $this->pagination(query: Discount::query(), columns: $columns, searchable: ['code', 'name']);
        $response = DiscountCollection::make($parameters);
        return successResponse(data: $response);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Discount $discount)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Discount $discount)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Discount $discount)
    {
        //
    }
}
