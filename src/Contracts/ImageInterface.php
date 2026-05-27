<?php

declare(strict_types=1);

namespace VigihdevWP\OpenGraph\Contracts;

interface ImageInterface
{
    public function getType(): string;
    public function getWidth(): int;
    public function getHeight(): int;
}
