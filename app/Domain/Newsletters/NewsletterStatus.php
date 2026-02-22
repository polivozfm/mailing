<?php

namespace App\Domain\Newsletters;

enum NewsletterStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Sent = 'sent';
    case Failed = 'failed';
}

