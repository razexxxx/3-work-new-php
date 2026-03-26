<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Entity\Comment;
use App\Service\CommentCollectionService;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

class CommentCollectionServiceTest extends TestCase
{
    private CommentCollectionService $service;

    protected function setUp(): void
    {
        $this->service = new CommentCollectionService();
    }

    public function testGetMostLikedComment(): void
    {
        $comments = new ArrayCollection([
            new Comment(true, 12),
            new Comment(false, 99),
            new Comment(true, 33),
        ]);

        $mostLiked = $this->service->getMostLikedComment($comments);

        self::assertNotNull($mostLiked);
        self::assertSame(99, $mostLiked->getLikes());
    }

    public function testGetMostLikedCommentReturnsNullForEmptyCollection(): void
    {
        $comments = new ArrayCollection();

        self::assertNull($this->service->getMostLikedComment($comments));
    }

    public function testGetApprovedCommentsReturnsOnlyApproved(): void
    {
        $comments = new ArrayCollection([
            new Comment(true, 10),
            new Comment(false, 50),
            new Comment(true, 70),
        ]);

        $approved = $this->service->getApprovedComments($comments);

        self::assertCount(2, $approved);
        foreach ($approved as $comment) {
            self::assertTrue($comment->isApproved());
        }
    }

    public function testHasCommentWithLikesMoreThan100(): void
    {
        $comments = new ArrayCollection([
            new Comment(true, 90),
            new Comment(false, 101),
        ]);

        self::assertTrue($this->service->hasCommentWithLikesMoreThan100($comments));
    }

    public function testHasCommentWithLikesMoreThan100ReturnsFalseWhenNoneFound(): void
    {
        $comments = new ArrayCollection([
            new Comment(true, 90),
            new Comment(false, 100),
        ]);

        self::assertFalse($this->service->hasCommentWithLikesMoreThan100($comments));
    }

    public function testHasApprovedCommentWithLikesMoreThan100(): void
    {
        $comments = new ArrayCollection([
            new Comment(false, 200),
            new Comment(true, 120),
        ]);

        self::assertTrue($this->service->hasApprovedCommentWithLikesMoreThan100($comments));
    }

    public function testHasApprovedCommentWithLikesMoreThan100ReturnsFalse(): void
    {
        $comments = new ArrayCollection([
            new Comment(false, 200),
            new Comment(true, 80),
            new Comment(true, 100),
        ]);

        self::assertFalse($this->service->hasApprovedCommentWithLikesMoreThan100($comments));
    }
}
