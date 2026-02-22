<?php

namespace App\Application\Templates;

use App\Domain\Templates\HtmlSanitizer;
use App\Models\HtmlTemplate;

final class UpdateHtmlTemplate
{
    public function __construct(private readonly HtmlSanitizer $sanitizer) {}

    public function execute(HtmlTemplate $template, string $name, string $htmlRaw): HtmlTemplate
    {
        $template->name = $name;
        $template->html_raw = $htmlRaw;
        $template->html_sanitized = $this->sanitizer->sanitize($htmlRaw);
        $template->save();

        return $template;
    }
}

