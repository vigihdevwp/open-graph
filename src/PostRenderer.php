<?php

declare(strict_types=1);

namespace VigihdevWP\OpenGraph;

use Opengraph\Writer;
use VigihdevWP\OpenGraph\Contracts\{FacebookInterface, PostGraphInterface, PostRendererInterface, TwitterInterface};
use VigihdevWP\OpenGraph\DTOs\{FacebookDto, TwitterDto};
use Yiisoft\Html\Tag\Meta;

final class PostRenderer implements PostRendererInterface
{

    /**
     *
     * @param FacebookDto $facebook
     * @param TwitterDto $twitter
     * @return void
     */
    public function __construct(
        private readonly FacebookInterface $facebook,
        private readonly TwitterInterface $twitter,
    ) {}

    public function render(PostGraphInterface $postGraph): string
    {

        $site = $this->twitter->getSite();
        $creator = $this->twitter->getCreator();
        $twitter_ = implode(PHP_EOL, [
            Meta::tag()->name('twitter:card')->content($this->twitter->getCard())->render(),
            Meta::tag()->name('twitter:site')->content(ltrim($site, "\\"))->render(),
            Meta::tag()->name('twitter:creator')->content(ltrim($creator, "\\"))->render(),
            Meta::tag()->name('twitter:title')->content($postGraph->getTitle())->render(),
            Meta::tag()->name('twitter:description')->content($postGraph->getDescription())->render(),
            Meta::tag()->name('twitter:image')->content($postGraph->getImageUrl())->render(),
        ]);

        $facebook_ = implode(PHP_EOL, [
            Meta::tag()->name('fb:app_id')->content($this->facebook->getAppId())->render(),
        ]);

        $description = $postGraph->getDescription();
        $description = preg_replace('/[^a-z-A-Z-0-9\s]+/', '', $description);

        $writer = new Writer();
        $writer->clear();
        $writer->append(Writer::OG_URL, $postGraph->getUrl());
        $writer->append(Writer::OG_TYPE, $postGraph->getType());
        $writer->append(Writer::OG_TITLE, $postGraph->getTitle());
        $writer->append(Writer::OG_DESCRIPTION, $description);
        $writer->append(Writer::OG_IMAGE, $postGraph->getImageUrl());

        return implode(PHP_EOL, [
            $writer->render(''),
            $twitter_,
            $facebook_,
        ]);
    }
}
