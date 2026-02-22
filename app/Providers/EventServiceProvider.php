<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\NewsletterDispatchRequested;
use App\Listeners\QueueNewsletterProcessing;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        NewsletterDispatchRequested::class => [
            QueueNewsletterProcessing::class,
        ],
    ];
}

