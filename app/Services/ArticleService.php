<?php

namespace App\Services;

use App\Models\Article;
use App\Models\User;

class ArticleService
{
    public function getArticles(?User $user, array $filters = [], int $perPage = 20)
    {
        $query = Article::query();

        if ($user && $user->preferences) {
            $preferences = $user->preferences;

            if (!empty($preferences->preferred_sources)) {
                $query->whereIn('source', $preferences->preferred_sources);
            }

            if (!empty($preferences->preferred_categories)) {
                $query->whereIn('category', $preferences->preferred_categories);
            }

            if ($preferences->preferred_language) {
                $query->where('language', $preferences->preferred_language);
            }
        }

        if (isset($filters['source'])) $query->where('source', $filters['source']);
        if (isset($filters['category'])) $query->where('category', $filters['category']);
        if (isset($filters['language'])) $query->where('language', $filters['language']);
        if (isset($filters['from'])) $query->whereDate('published_at', '>=', $filters['from']);
        if (isset($filters['to'])) $query->whereDate('published_at', '<=', $filters['to']);

        return $query->orderBy('published_at', 'desc')->paginate($perPage);
    }
}
