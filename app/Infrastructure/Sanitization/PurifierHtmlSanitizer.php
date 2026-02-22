<?php

namespace App\Infrastructure\Sanitization;

use App\Domain\Templates\HtmlSanitizer;
use Mews\Purifier\Facades\Purifier;

final class PurifierHtmlSanitizer implements HtmlSanitizer
{
    public function sanitize(string $html): string
    {
        return Purifier::clean($html, 'newsletter_html');
    }
}


