<?php

declare(strict_types=1);

namespace VigihdevWP\OpenGraph\DTOs;

use VigihdevWP\OpenGraph\Contracts\FacebookInterface;

final class FacebookDto implements FacebookInterface
{

    public function __construct(
        private readonly string $appId
    ) {}

    public function getAppId(): string
    {
        return $this->appId;
    }
}
