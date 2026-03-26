<?php

declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Comment;
use App\Entity\Post;
use PHPUnit\Framework\TestCase;

class PostTest extends TestCase
{
    public function testRemoveNotApprovedComments(): void
    {
        $post = new Post('Post title');
        $post->addComment(new Comment(true, 10));
        $post->addComment(new Comment(false, 20));
        $post->addComment(new Comment(true, 30));

        $post->removeNotApprovedComments();

        self::assertCount(2, $post->getComments());
        foreach ($post->getComments() as $comment) {
            self::assertTrue($comment->isApproved());
        }
    }

    public function testGetAverageLikes(): void
    {
        $post = new Post('Post title');
        $post->addComment(new Comment(true, 10));
        $post->addComment(new Comment(false, 20));
        $post->addComment(new Comment(true, 30));

        self::assertEqualsWithDelta(20.0, $post->getAverageLikes(), 0.00001);
    }

    public function testGetAverageLikesForEmptyCollectionReturnsZero(): void
    {
        $post = new Post('Post title');

        self::assertSame(0.0, $post->getAverageLikes());
    }
}
