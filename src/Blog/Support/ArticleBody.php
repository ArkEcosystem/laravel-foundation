<?php

declare(strict_types=1);

namespace ARKEcosystem\Foundation\Blog\Support;

use ARKEcosystem\Foundation\CommonMark\Facades\Markdown;
use ARKEcosystem\Foundation\UserInterface\Support\Enums\AlertType;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

final class ArticleBody
{
    private const ALERT_PATTERN = '/<x-alert\b([^>]*)>(.*?)<\/x-alert>/s';

    private const TYPES = [
        AlertType::INFO,
        AlertType::SUCCESS,
        AlertType::WARNING,
        AlertType::ERROR,
        AlertType::HINT,
    ];

    // Older versions of the markdown editor inserted "danger", which the alert component does not support.
    private const TYPE_ALIASES = [
        'danger' => AlertType::ERROR,
    ];

    /**
     * Article bodies come from the database, so they are never compiled as Blade. Only the
     * `<x-alert>` tags are rendered as components, to avoid running arbitrary Blade from the body.
     */
    public static function render(string $body): string
    {
        $alerts = [];

        $body = preg_replace_callback(self::ALERT_PATTERN, function (array $match) use (&$alerts): string {
            $placeholder = 'ARTICLE-ALERT-'.count($alerts).'-'.bin2hex(random_bytes(8));

            $alerts[$placeholder] = self::renderAlert($match[1], $match[2]);

            return "\n\n".$placeholder."\n\n";
        }, $body) ?? $body;

        $html = (string) Markdown::convert($body);

        foreach ($alerts as $placeholder => $alert) {
            $html = str_replace(['<p>'.$placeholder.'</p>', $placeholder], $alert, $html);
        }

        return $html;
    }

    private static function renderAlert(string $attributes, string $content): string
    {
        $type = strtolower(self::attribute($attributes, 'type') ?? AlertType::INFO);
        $type = self::TYPE_ALIASES[$type] ?? $type;

        return Blade::render('<x-ark-alert :type="$type" :title="$title">{{ $content }}</x-ark-alert>', [
            'type'    => in_array($type, self::TYPES, true) ? $type : AlertType::INFO,
            'title'   => self::attribute($attributes, 'title'),
            'content' => new HtmlString((string) Markdown::convert(trim($content))),
        ]);
    }

    private static function attribute(string $attributes, string $name): ?string
    {
        if (preg_match('/\b'.$name.'\s*=\s*"([^"]*)"/', $attributes, $match) !== 1) {
            return null;
        }

        return html_entity_decode($match[1]);
    }
}
