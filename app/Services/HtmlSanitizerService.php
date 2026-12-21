<?php

namespace App\Services;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class HtmlSanitizerService
{
    private HtmlSanitizer $sanitizer;

    public function __construct()
    {
        $config = (new HtmlSanitizerConfig)
            ->allowSafeElements()
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowMediaSchemes(['http', 'https'])
            ->allowAttribute('class', '*')
            ->allowAttribute('dir', '*')
            ->allowAttribute('lang', '*')
            ->allowAttribute('style', ['img', 'table', 'td', 'th', 'p', 'span', 'div', 'figure'])
            ->allowAttribute('target', 'a')
            ->allowAttribute('rel', 'a')
            ->allowAttribute('colspan', ['td', 'th'])
            ->allowAttribute('rowspan', ['td', 'th'])
            ->allowAttribute('width', ['img', 'table', 'td', 'th'])
            ->allowAttribute('height', ['img'])
            ->allowAttribute('alt', 'img')
            ->allowAttribute('title', ['a', 'img', 'abbr'])
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->blockElement('script')
            ->blockElement('style')
            ->blockElement('iframe')
            ->blockElement('object')
            ->blockElement('embed')
            ->blockElement('form')
            ->blockElement('input');

        $this->sanitizer = new HtmlSanitizer($config);
    }

    public function sanitize(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return $html;
        }

        return $this->sanitizer->sanitize($html);
    }
}
