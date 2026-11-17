<?php

namespace App\Permissions\V1;

use App\Models\User;

/**
 * Every ability name in one place, plus the rule that decides who receives which.
 * Format: resource:action. "own" means "only for things I own".
 */
final class Abilities
{
    // Review abilities
    public const CreateReview = 'review:create';
    public const CreateOwnReview = 'review:own:create';
    public const UpdateReview = 'review:update';
    public const UpdateOwnReview = 'review:own:update';
    public const ReplaceReview = 'review:replace';
    public const DeleteReview = 'review:delete';
    public const DeleteOwnReview = 'review:own:delete';

    // User management abilities (managers only)
    public const CreateUser = 'user:create';
    public const UpdateUser = 'user:update';
    public const ReplaceUser = 'user:replace';
    public const DeleteUser = 'user:delete';

    /**
     * Returns the list of abilities a user receives. The list is written into the
     * JWT at login, so the policies can read it without querying the database.
     */
    public static function getAbilities(User $user): array
    {
        if ($user->is_manager) {
            return [
                self::CreateReview,
                self::UpdateReview,
                self::ReplaceReview,
                self::DeleteReview,
                self::CreateUser,
                self::UpdateUser,
                self::ReplaceUser,
                self::DeleteUser,
            ];
        }

        // Regular users may only act on their own reviews
        return [
            self::CreateOwnReview,
            self::UpdateOwnReview,
            self::DeleteOwnReview,
        ];
    }
}
