<?php

declare(strict_types=1);

namespace VigihdevWP\OpenGraph\Contracts;

interface PostRendererInterface
{
    public function render(PostGraphInterface $postGraph): string;
}
