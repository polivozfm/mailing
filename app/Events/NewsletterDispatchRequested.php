<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

final class NewsletterDispatchRequested
{
    use Dispatchable;

    public function __construct(public readonly int $newsletterId) {}
}
