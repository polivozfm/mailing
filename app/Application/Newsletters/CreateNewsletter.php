<?php

namespace App\Application\Newsletters;

use App\Domain\Newsletters\NewsletterStatus;
use App\Models\Newsletter;
use Carbon\Carbon;

final class CreateNewsletter
{
    /**
     * @param array<int, array{email:string,name?:string|null}> $recipients
     */
    public function execute(
        int $userId,
        int $templateId,
        string $subject,
        Carbon $dateSend,
        array $recipients
    ): Newsletter {
        $recipients = array_values($recipients);

        return Newsletter::create([
            'created_by' => $userId,
            'template_id' => $templateId,
            'subject' => $subject,
            'date_send' => $dateSend,
            'recipients' => $recipients,
            'status' => NewsletterStatus::Pending->value,
            'total_recipients' => count($recipients),
        ]);
    }
}


