<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Comment;
use App\Entity\Post;
use App\Service\CommentCollectionService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:comments:demo', description: 'Demo for all comment task variants.')]
class DemoCommentTaskCommand extends Command
{
    protected static $defaultName = 'app:comments:demo';

    public function __construct(
        private readonly CommentCollectionService $commentCollectionService
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $post = new Post('Symfony task');
        $post->addComment(new Comment(true, 25));
        $post->addComment(new Comment(false, 3));
        $post->addComment(new Comment(true, 140));

        $output->writeln('Variant 1');
        $output->writeln('Average likes before remove: ' . $post->getAverageLikes());
        $post->removeNotApprovedComments();
        $output->writeln('Comments after remove not approved: ' . $post->getComments()->count());
        $output->writeln('Average likes after remove: ' . $post->getAverageLikes());

        $output->writeln('');
        $output->writeln('Variant 2');
        $mostLiked = $this->commentCollectionService->getMostLikedComment($post->getComments());
        $approved = $this->commentCollectionService->getApprovedComments($post->getComments());
        $output->writeln('Most liked comment likes: ' . ($mostLiked?->getLikes() ?? 0));
        $output->writeln('Approved comments count: ' . $approved->count());

        $output->writeln('');
        $output->writeln('Variant 3');
        $output->writeln(
            'Has comment with likes > 100: ' .
            ($this->commentCollectionService->hasCommentWithLikesMoreThan100($post->getComments()) ? 'yes' : 'no')
        );
        $output->writeln(
            'Has approved comment with likes > 100: ' .
            ($this->commentCollectionService->hasApprovedCommentWithLikesMoreThan100($post->getComments()) ? 'yes' : 'no')
        );

        return Command::SUCCESS;
    }
}
