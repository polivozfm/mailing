<?php

namespace App\Jobs;

use App\Domain\Newsletters\NewsletterStatus;
use App\Models\Newsletter;
use App\Models\NewsletterLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

final class ProcessNewsletterJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public readonly int $newsletterId) {}

    public function handle(): void
    {
        $nl = Newsletter::query()->with('template')->find($this->newsletterId);
        if (!$nl) throw new ModelNotFoundException("Newsletter {$this->newsletterId} not found");

        if ($nl->status !== NewsletterStatus::Processing->value) {
            Log::warning('newsletter_process_skipped', ['id' => $nl->id, 'status' => $nl->status]);
            return;
        }

        $recipients = $nl->recipients ?? [];
        $total = count($recipients);

        Log::info('newsletter_process_start', ['id' => $nl->id, 'total' => $total]);

        // Crear logs "queued" (bulk)
        $now = now();
        $rows = [];
        foreach ($recipients as $r) {
            $rows[] = [
                'newsletter_id' => $nl->id,
                'recipient_email' => $r['email'],
                'recipient_name' => $r['name'] ?? null,
                'status' => 'queued',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        if ($rows) {
            NewsletterLog::query()->insert($rows);
        }

        // Despachar job por destinatario
        foreach ($recipients as $r) {
            SendNewsletterToRecipientJob::dispatch(
                $nl->id,
                $r['email'],
                $r['name'] ?? null
            )->onQueue('newsletters-send');
        }

        Log::info('newsletter_process_dispatched', ['id' => $nl->id]);
    }
}

