<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Tag\TagCollection;
use App\Models\Tag;
use App\Traits\Pagination;
use Illuminate\Http\Request;

class TagController extends Controller
{
    use Pagination;

    public function index(Request $request)
    {
        $mode = $request->query('mode') == 'all';

        $columns = ['id', 'name', 'slug', 'published', 'created_at'];

        $resource = $this->pagination(columns: $columns, query: Tag::query(), all: $mode);

        $response = new TagCollection($resource);

        return successResponse("Lấy danh sách thẻ thành công.", $response);
    }
}
