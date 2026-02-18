<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    /**
     * Determine if the user can view the model.
     */
    public function view(User $user, Article $article): bool
    {
        return true; // Anyone can view published articles
    }

    /**
     * Determine if the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // Any authenticated user can create articles
    }

    /**
     * Determine if the user can update the model.
     */
    public function update(User $user, Article $article): bool
    {
        return $user->id === $article->user_id; // Only author can update
    }

    /**
     * Determine if the user can delete the model.
     */
    public function delete(User $user, Article $article): bool
    {
        return $user->id === $article->user_id; // Only author can delete
    }
}
