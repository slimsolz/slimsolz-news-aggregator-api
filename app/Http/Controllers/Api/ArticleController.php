<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(private ArticleService $articleService) {}

    /**
     * Get all articles
     *
     * Retrieve paginated articles, optionally filtered by category, source, or language.
     *
     * @queryParam category string Filter by category. Example: technology
     * @queryParam language string Filter by language. Example: en
     * @queryParam per_page int Number of articles per page. Default: 20
     *
     * @response 200 {
     *   "success": true,
     *   "data": {
     *     "data": [
     *       {
     *         "id": 1,
     *         "title": "Sample Article",
     *         "slug": "sample-article",
     *         "url": "https://example.com/sample-article",
     *         "summary": "This is a sample summary.",
     *         "source": "Example News",
     *         "author": "John Doe",
     *         "category": "technology",
     *         "language": "en",
     *         "published_at": "2024-01-15T10:30:00.000000Z"
     *       }
     *     ],
     *     "current_page": 1,
     *     "last_page": 3,
     *     "per_page": 20,
     *     "total": 50
     *   }
     * }
    */
    public function index(Request $request)
    {
        $filters = $request->only(['source', 'category', 'language', 'from', 'to']);
        $perPage = $request->get('per_page', 20);

        $articles = $this->articleService->getArticles($request->user(), $filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => $articles,
        ]);
    }


    /**
     * Get a single article
     *
     * @urlParam article int required The ID of the article. Example: 1
     *
     * @response 200 {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "title": "Sample Article",
     *     "slug": "sample-article",
     *     "url": "https://example.com/sample-article",
     *     "summary": "This is a sample summary.",
     *     "source": "Example News",
     *     "author": "John Doe",
     *     "category": "technology",
     *     "language": "en",
     *     "published_at": "2024-01-15T10:30:00.000000Z"
     *   }
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Article not found"
     * }
     */
    public function show(Article $article): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $article,
        ]);
    }
}
