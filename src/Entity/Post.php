<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class Post
{
    /** @var Collection<int, Comment> */
    private Collection $comments;

    public function __construct(
        private string $title
    ) {
        $this->comments = new ArrayCollection();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    /** @return Collection<int, Comment> */
    public function getComments(): Collection
    {
        return $this->comments;
    }

    public function addComment(Comment $comment): void
    {
        if (!$this->comments->contains($comment)) {
            $this->comments->add($comment);
        }
    }

    public function removeComment(Comment $comment): void
    {
        $this->comments->removeElement($comment);
    }

    // Variant 1: remove all not approved comments from collection.
    public function removeNotApprovedComments(): void
    {
        $this->comments = $this->comments->filter(
            static fn (Comment $comment): bool => $comment->isApproved()
        );
    }

    // Variant 1: get average likes for all comments.
    public function getAverageLikes(): float
    {
        if ($this->comments->isEmpty()) {
            return 0.0;
        }

        $sum = array_sum(
            $this->comments
                ->map(static fn (Comment $comment): int => $comment->getLikes())
                ->toArray()
        );

        return $sum / $this->comments->count();
    }
}
