<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class LoadMoreResponse
{
    public static function fromPaginator(
        LengthAwarePaginator $paginator,
        string $rowsView,
        array $data = [],
    ): JsonResponse {
        return response()->json([
            'html' => view($rowsView, $data)->render(),
            'next_page_url' => $paginator->nextPageUrl(),
            'loaded_count' => count($paginator->items()),
            'total_count' => $paginator->total(),
        ]);
    }
}
