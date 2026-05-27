<?php

declare(strict_types=1);

namespace VigihdevWP\OpenGraph\Contracts;

interface TwitterInterface
{
    public function getCard(): string;
    public function getSite(): string;
    public function getCreator(): string;
}
