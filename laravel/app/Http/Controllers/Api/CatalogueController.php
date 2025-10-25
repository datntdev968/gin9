<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Catalogue\CatalogueRequest;
use App\Http\Resources\Catalogue\CatalogueCollection;
use App\Http\Resources\Catalogue\CatalogueResource;
use App\Models\Catalogue;
use App\Traits\Pagination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CatalogueController extends Controller
{
    use Pagination;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $searchText = $request->input('searchText');
        $status = $request->input('status', 'all'); // mặc định 'all'

        // Lấy toàn bộ catalogue
        $allCatalogues = Catalogue::query()->latest()->get();

        // Nếu status khác 'all', lọc ra các bản ghi khớp
        if ($status !== 'all') {
            $matched = $allCatalogues->filter(function ($item) use ($status) {
                return $item->status === $status;
            });

            // Lấy tất cả ancestor id để giữ cấu trúc cây
            $idsToKeep = collect();

            $matched->each(function ($item) use ($allCatalogues, &$idsToKeep) {
                $idsToKeep->push($item->id);
                $parentId = $item->parent_id;
                while ($parentId) {
                    if (!$idsToKeep->contains($parentId)) {
                        $idsToKeep->push($parentId);
                    }
                    $parent = $allCatalogues->firstWhere('id', $parentId);
                    $parentId = $parent ? $parent->parent_id : null;
                }
            });

            $allCatalogues = $allCatalogues->filter(function ($item) use ($idsToKeep) {
                return $idsToKeep->contains($item->id);
            });
        }

        // Nếu có filter searchText
        if ($searchText) {
            $matched = $allCatalogues->filter(function ($item) use ($searchText) {
                return str_contains(strtolower($item->name), strtolower($searchText)) ||
                    str_contains(strtolower($item->code), strtolower($searchText));
            });

            $idsToKeep = collect();

            $matched->each(function ($item) use ($allCatalogues, &$idsToKeep) {
                $idsToKeep->push($item->id);
                $parentId = $item->parent_id;
                while ($parentId) {
                    if (!$idsToKeep->contains($parentId)) {
                        $idsToKeep->push($parentId);
                    }
                    $parent = $allCatalogues->firstWhere('id', $parentId);
                    $parentId = $parent ? $parent->parent_id : null;
                }
            });

            $allCatalogues = $allCatalogues->filter(function ($item) use ($idsToKeep) {
                return $idsToKeep->contains($item->id);
            });
        }

        $sortedCatalogues = $this->sortCatalogues($allCatalogues);

        return successResponse(
            "Lấy danh sách thành công.",
            ['items' => CatalogueResource::collection($sortedCatalogues)]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CatalogueRequest $request)
    {
        $credentials = $request->validated();

        return transaction(function () use ($credentials) {

            if (!empty($credentials['parent_id'])) {
                $parent = Catalogue::query()->findOrFail($credentials['parent_id']);
                $credentials['level'] = $parent->level + 1;
            }

            $credentials['published'] ??= 1;

            $credentials['slug'] ??= Str::slug($credentials['name']);

            $credentials['code'] = generateCode('catalogues', 'DM');

            $catalogue = Catalogue::create($credentials);

            return successResponse(message: 'Tạo mới danh mục thành công.', data: $catalogue);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $columns = ['parent_id', 'level', 'name', 'slug', 'description', 'content', 'image', 'banner', 'seo_title', 'seo_description', 'position', 'is_featured', 'published', 'created_at'];
        $resource = Catalogue::query()
            ->select($columns)
            ->with('parent')
            ->findOrFail($id);

        $response = new CatalogueResource($resource);

        return successResponse(data: $response);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CatalogueRequest $request, string $id)
    {
        $credentials = $request->validated();

        return transaction(function () use ($credentials, $id) {
            $catalogue = Catalogue::query()->findOrFail($id);

            if (!empty($credentials['parent_id'])) {
                if ($credentials['parent_id'] != $catalogue->parent_id) {
                    $parent = Catalogue::query()->findOrFail($credentials['parent_id']);
                    $credentials['level'] = $parent->level + 1;
                }
            } else {
                // Không chọn danh mục cha nữa → set level = 0
                $credentials['level'] = 1;
                $credentials['parent_id'] = null;
            }

            // Tự sinh slug nếu không có
            $credentials['slug'] ??= Str::slug($credentials['name']);

            $catalogue->update($credentials);

            return successResponse('Cập nhật danh mục thành công.');
        });
    }

    public function getTreeData()
    {
        // Lấy toàn bộ danh sách catalogues
        $catalogues = Catalogue::query()
            ->select('id', 'parent_id', 'name')
            ->latest()
            ->get();

        // Chuyển thành mảng
        $flatArray = $catalogues->toArray();

        // Build tree
        $tree = $this->buildTree($flatArray);

        return successResponse(
            data: $tree
        );
    }

    /**
     * Sắp xếp danh sách cha-con đứng cạnh nhau (depth-first).
     */
    private function sortCatalogues(Collection $catalogues, $parentId = null): Collection
    {
        $result = collect();

        $catalogues->where('parent_id', $parentId)
            ->sortBy('position')
            ->each(function ($catalogue) use ($catalogues, &$result) {
                $result->push($catalogue);
                $result = $result->merge($this->sortCatalogues($catalogues, $catalogue->id));
            });

        return $result;
    }

    private function buildTree(array $items, $parentId = null)
    {
        $branch = [];

        foreach ($items as $item) {
            if ($item['parent_id'] == $parentId) {
                $children = $this->buildTree($items, $item['id']);

                $node = [
                    'label' => $item['name'],
                    'value' => $item['id'],
                    'key'   => $item['id'],
                ];

                if ($children) {
                    $node['children'] = $children;
                }

                $branch[] = $node;
            }
        }

        return $branch;
    }

    public function listTree()
    {
        // Lấy tất cả danh mục cần thiết
        $catalogues = Catalogue::query()
            ->select('id', 'parent_id', 'name')
            ->orderBy('position')
            ->get()
            ->toArray();

        // Build dạng cây
        $tree = $this->buildTree($catalogues);

        return successResponse('Lấy danh sách cây thành công.', $tree);
    }
}
