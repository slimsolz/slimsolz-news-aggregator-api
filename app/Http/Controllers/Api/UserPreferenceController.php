<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePreferenceRequest;
use App\Services\UserPreferenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserPreferenceController extends Controller
{
    public function __construct(private UserPreferenceService $preferenceService) {}

    /**
     * Get user preferences
     *
     * Retrieve the current authenticated user's saved preferences.
     *
     * @authenticated
     *
     * @response 200 {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "user_id": 1,
     *     "preferred_sources": ["bbc-news", "cnn"],
     *     "preferred_categories": ["technology", "health"],
     *     "preferred_language": "en",
     *     "email_notifications": true,
     *     "created_at": "2025-09-10T10:00:00.000000Z",
     *     "updated_at": "2025-09-10T10:00:00.000000Z"
     *   }
     * }
     *
     * @response 401 {
     *   "message": "Unauthenticated."
     * }
    */
    public function show(Request $request): JsonResponse
    {
        $preference = $this->preferenceService->get($request->user());

        return response()->json([
            'success' => true,
            'data' => $preference,
        ]);
    }


    /**
     * Update user preferences
     *
     * Update the current authenticated user's news source, category, language and notification preferences.
     *
     * @authenticated
     *
     * @bodyParam preferred_sources array Example: ["bbc-news","cnn"]
     * @bodyParam preferred_categories array Example: ["technology","health"]
     * @bodyParam preferred_language string Example: "en"
     * @bodyParam email_notifications boolean Example: true
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Preferences updated successfully",
     *   "data": {
     *     "id": 1,
     *     "user_id": 1,
     *     "preferred_sources": ["bbc-news","cnn"],
     *     "preferred_categories": ["technology","health"],
     *     "preferred_language": "en",
     *     "email_notifications": true,
     *     "created_at": "2025-09-10T10:00:00.000000Z",
     *     "updated_at": "2025-09-10T10:05:00.000000Z"
     *   }
     * }
     *
     * @response 401 {
     *   "message": "Unauthenticated."
     * }
    */
    public function update(UpdatePreferenceRequest $request): JsonResponse
    {
        $preference = $this->preferenceService->update($request->user(), $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Preferences updated successfully',
            'data' => $preference,
        ]);
    }
}
