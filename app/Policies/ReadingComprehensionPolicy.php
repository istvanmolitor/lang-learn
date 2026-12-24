<?php

namespace App\Policies;

use App\Models\ReadingComprehension;
use App\Models\User;

class ReadingComprehensionPolicy
{
    /**
     * Determine whether the user can create reading comprehension texts.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the reading comprehension text.
     */
    public function update(User $user, ReadingComprehension $readingComprehension): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the reading comprehension text.
     */
    public function delete(User $user, ReadingComprehension $readingComprehension): bool
    {
        return $user->isAdmin();
    }
}
