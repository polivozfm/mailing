<?php

namespace App\Domain\Templates;

interface HtmlSanitizer
{
    public function sanitize(string $html): string;
}

