<?php

namespace App\Listeners;

use App\Events\NewsletterDispatchRequested;
use App\Jobs\ProcessNewsletterJob;

final class QueueNewsletterProcessing
{
    public function handle(NewsletterDispatchRequested $event): void
    {
        ProcessNewsletterJob::dispatch($event->newsletterId)
            ->onQueue('newsletters');
    }
}

