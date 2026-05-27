<?php

declare(strict_types=1);

namespace VigihdevWP\OpenGraph\Support;

final class WpOpenGraphHelper
{
    /**
     * The regular expressions used to clean the post content.
     *
     * This array contains the regular expressions used to clean the post content from HTML tags, styles, comments, and URLs.
     *
     * @var string[]
     */
    private const CLEAN_PATTERNS = [
        '<style[^>]*>.*?<\/style>',
        '<(?:\/)?\w+>',
        '<\w+\s+[^>]+?\>',
        '<\!--\s*[^>]+?-->',
        '\[(?:\/)?caption.*?\]',
        '\[(?:\s|)[^\]]+?\]',
        'http(?:s|):\/\/[\w\.\-\/]+',
    ];

    /**
     * Gets all image URLs from the post content.
     *
     * This method extracts all image URLs from the post content using a regular expression.
     * It returns an array of image URLs found in the content.
     *
     * @return string[] An array of image URLs.
     */
    public static function getImagesFromPostContent(string $content): array
    {

        $results = [];
        if (empty($content) || !is_string($content)) {
            return $results;
        }

        $pattern = '/<img\s+[^>]*?src=([\'"])(.*?)\1/mi';
        preg_match_all($pattern, $content, $matches, PREG_SET_ORDER, 0);
        if (is_array($matches) && count($matches) > 0) {
            foreach ($matches as $match) {
                if (isset($match[2]) && !empty($match[2])) {
                    $results[] = $match[2];
                }
            }
        }
        return $results;
    }

    /**
     * Gets the post content as a string, with the option to truncate to a certain length
     *
     * This method cleans the post content from HTML tags, styles, comments, and URLs.
     * It returns the post content or a truncated version of it.
     *
     * @param string $content the content to clean
     * @param int $length the length of the content to return. If 0, return the full content.
     * @return string the cleaned content
     */
    public static function getWordContent(string $content, int $length = 0): string
    {
        if (empty($content) || !is_string($content)) {
            return '';
        }

        // Remove HTML tags, styles, comments, and URLs using regex
        $patterns = implode('|', self::CLEAN_PATTERNS);;

        // Remove HTML tags, styles, comments, and URLs
        $content = preg_replace("/{$patterns}/mi", '', $content);
        $content = preg_replace('/[\n\r\t\/]+/m', ' ', $content);
        $content = preg_replace('/\s{2,}/m', ' ', $content);
        $content = trim($content);

        return $length > 0 ? trim(substr($content, 0, $length)) : $content;
    }

    /**
     * Gets the post content as a string, with the option to truncate to a certain length
     *
     * This method cleans the post content from HTML tags, styles, comments, and URLs.
     * It returns the post content or a truncated version of it.
     *
     * @param string $content the content to clean
     * @param int $length the length of the content to return. If 0, return the full content.
     * @return string the cleaned content
     */
    public static function getKeywordContent(string $content): string
    {
        $content = self::getWordContent($content, 255);
        $content = preg_replace('/[^a-zA-Z0-9\s]/', '', $content);
        $content = preg_replace('/\s{2,}/m', ' ', $content);

        $contents = array_map('strtolower', explode(' ', $content));
        $contents = array_unique($contents);
        $contents = array_slice($contents, 0, 15);
        $content = implode(',', $contents);

        return $content;
    }
}
