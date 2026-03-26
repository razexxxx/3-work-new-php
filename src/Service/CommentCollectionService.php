<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Comment;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class CommentCollectionService
{
    /**
     * Variant 2:
     * Get comment with the highest likes count.
     *
     * @param Collection<int, Comment> $comments
     */
    public function getMostLikedComment(Collection $comments): ?Comment
    {
        if ($comments->isEmpty()) {
            return null;
        }

        $max = null;
        foreach ($comments as $comment) {
            if ($max === null || $comment->getLikes() > $max->getLikes()) {
                $max = $comment;
            }
        }

        return $max;
    }

    /**
     * Variant 2:
     * Return only approved comments as a collection.
     *
     * @param Collection<int, Comment> $comments
     *
     * @return Collection<int, Comment>
     */
    public function getApprovedComments(Collection $comments): Collection
    {
        return new ArrayCollection(
            $comments
                ->filter(static fn (Comment $comment): bool => $comment->isApproved())
                ->toArray()
        );
    }

    /**
     * Variant 3:
     * Check if there is a comment with likes > 100.
     *
     * @param Collection<int, Comment> $comments
     */
    public function hasCommentWithLikesMoreThan100(Collection $comments): bool
    {
        return $comments->exists(
            static fn (int $key, Comment $comment): bool => $comment->getLikes() > 100
        );
    }

    /**
     * Variant 3:
     * Check if at least one approved comment has likes > 100.
     *
     * @param Collection<int, Comment> $comments
     */
    public function hasApprovedCommentWithLikesMoreThan100(Collection $comments): bool
    {
        return $comments->exists(
            static fn (int $key, Comment $comment): bool => $comment->isApproved() && $comment->getLikes() > 100
        );
    }
}
