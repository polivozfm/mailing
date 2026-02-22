<?php

namespace App\Application\Templates;

use App\Domain\Templates\HtmlSanitizer;
use App\Models\HtmlTemplate;

final class CreateHtmlTemplate
{
    public function __construct(private readonly HtmlSanitizer $sanitizer) {}

    public function execute(int $userId, string $name, string $htmlRaw): HtmlTemplate
    {
        $sanitized = $this->sanitizer->sanitize($htmlRaw);

        return HtmlTemplate::create([
            'created_by' => $userId,
            'name' => $name,
            'html_raw' => $htmlRaw,
            'html_sanitized' => $sanitized,
        ]);
    }
}


