<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class HtmlBersih
{
    public static function bersihkan(?string $html): ?string
    {
        if (blank($html)) {
            return null;
        }

        $config = (new HtmlSanitizerConfig())
            ->allowSafeElements()
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->allowMediaSchemes(['http', 'https'])
            ->allowAttribute('class', '*')
            ->allowAttribute('style', '*');

        $hasil = (new HtmlSanitizer($config))->sanitize($html);

        return str_replace(['&nbsp;', '&#160;', "\u{00A0}"], ' ', $hasil);
    }
}