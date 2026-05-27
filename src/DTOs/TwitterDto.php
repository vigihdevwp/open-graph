<?php

declare(strict_types=1);

namespace VigihdevWP\OpenGraph\DTOs;

use VigihdevWP\OpenGraph\Contracts\TwitterInterface;

final class TwitterDto implements TwitterInterface
{
    public function __construct(
        private readonly string $card,
        private readonly string $site,
        private readonly string $creator
    ) {}

    public function getCard(): string
    {
        return $this->card;
    }

    public function getSite(): string
    {
        return $this->site;
    }

    public function getCreator(): string
    {
        return $this->creator;
    }
}
