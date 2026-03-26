<?php

declare(strict_types=1);

namespace App\Entity;

class Comment
{
    public function __construct(
        private bool $isApproved,
        private int $likes
    ) {
    }

    public function isApproved(): bool
    {
        return $this->isApproved;
    }

    public function setApproved(bool $isApproved): void
    {
        $this->isApproved = $isApproved;
    }

    public function getLikes(): int
    {
        return $this->likes;
    }

    public function setLikes(int $likes): void
    {
        $this->likes = $likes;
    }
}
