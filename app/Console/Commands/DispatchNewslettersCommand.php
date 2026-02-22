<?php

namespace App\Console\Commands;

use App\Domain\Newsletters\NewsletterStatus;
use App\Events\NewsletterDispatchRequested;
use App\Models\Newsletter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class DispatchNewslettersCommand extends Command
{
    protected $signature = 'newsletter:dispatch {--batch=25}';
    protected $description = 'Detecta newsletters pendientes, las pasa a processing y dispara evento de dispatch';

    public function handle(): int
    {
        $batch = (int) $this->option('batch');

        $picked = [];

        DB::transaction(function () use ($batch, &$picked) {
            $rows = Newsletter::query()
                ->where('status', NewsletterStatus::Pending->value)
                ->where('date_send', '<=', now())
                ->orderBy('date_send')
                ->limit($batch)
                ->lockForUpdate()
                ->skipLocked()
                ->get();

            foreach ($rows as $nl) {
                $nl->status = NewsletterStatus::Processing->value;
                $nl->processing_started_at = now();
                $nl->save();

                $picked[] = $nl->id;
            }
        });

        foreach ($picked as $id) {
            event(new NewsletterDispatchRequested($id));
        }

        Log::info('newsletter_dispatch_command', ['count' => count($picked), 'ids' => $picked]);

        $this->info("Dispatched: " . count($picked));
        return self::SUCCESS;
    }
}


