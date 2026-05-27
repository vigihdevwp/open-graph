<?php

declare(strict_types=1);

namespace VigihdevWP\OpenGraph\DTOs;

use VigihdevWP\OpenGraph\Contracts\PostGraphInterface;
use VigihdevWP\OpenGraph\Support\WpOpenGraphHelper;
use WP_Post;

final class PostGraphDto implements PostGraphInterface
{
    public function __construct(
        private readonly WP_Post $post,
        private readonly string $imageDefaultUrl,
        private readonly ?string $siteName = null,
        private readonly string $type = 'website',
        private readonly string $locale = 'id_ID',
        private readonly int $imageWidth = 1200,
        private readonly int $imageHeight = 630
    ) {}

    public function getTitle(): string
    {
        return $this->post->post_title;
    }

    public function getDescription(): string
    {
        return WpOpenGraphHelper::getWordContent($this->post->post_content, 200);
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getUrl(): string
    {
        return get_permalink($this->post);
    }

    public function getImageUrl(): string
    {
        $imageUrls = WpOpenGraphHelper::getImagesFromPostContent($this->post->post_content);
        $imageUrl = empty($imageUrls) ? $this->imageDefaultUrl : $imageUrls[0];
        return $imageUrl;
    }

    public function getSiteName(): ?string
    {
        return $this->siteName;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function getImageWidth(): int
    {
        return $this->imageWidth;
    }

    public function getImageHeight(): int
    {
        return $this->imageHeight;
    }
}
