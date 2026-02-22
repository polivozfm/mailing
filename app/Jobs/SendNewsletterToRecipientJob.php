<?php

namespace App\Jobs;

use App\Mail\NewsletterMail;
use App\Models\Newsletter;
use App\Models\NewsletterLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

final class SendNewsletterToRecipientJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public function __construct(
        public readonly int $newsletterId,
        public readonly string $email,
        public readonly ?string $name
    ) {}

    public function backoff(): array
    {
        // backoff exponencial
        return [60, 300, 900, 1800, 3600];
    }

    public function handle(): void
    {
        $nl = Newsletter::query()->with('template')->findOrFail($this->newsletterId);

        // Si ya terminó/cambió de estado, evita envíos tardíos
        if (!in_array($nl->status, ['processing'], true)) {
            Log::warning('newsletter_send_skipped', [
                'id' => $nl->id,
                'status' => $nl->status,
                'email' => $this->email
            ]);
            return;
        }

        $logRow = NewsletterLog::query()
            ->where('newsletter_id', $nl->id)
            ->where('recipient_email', $this->email)
            ->first();

        try {
            $html = $nl->template->html_sanitized;

            // Reemplazo simple de variables (producción: puedes ampliar con motor de plantillas)
            $html = str_replace(['{{email}}','{{name}}'], [$this->email, $this->name ?? ''], $html);

            Mail::to([$this->email => $this->name])
                ->send(new NewsletterMail($nl->subject, $html));

            DB::transaction(function () use ($nl, $logRow) {
                if ($logRow) {
                    $logRow->status = 'sent';
                    $logRow->sent_at = now();
                    $logRow->error = null;
                    $logRow->save();
                }

                Newsletter::query()
                    ->whereKey($nl->id)
                    ->update([
                        'sent_count' => DB::raw('sent_count + 1'),
                    ]);
            });

            Log::info('newsletter_send_success', ['id' => $nl->id, 'email' => $this->email]);

            $this->tryFinalize($nl->id);
        } catch (\Throwable $e) {
            Log::warning('newsletter_send_failed', [
                'id' => $nl->id,
                'email' => $this->email,
                'error' => $e->getMessage(),
            ]);

            DB::transaction(function () use ($nl, $logRow, $e) {
                if ($logRow) {
                    $logRow->status = 'failed';
                    $logRow->error = $e->getMessage();
                    $logRow->save();
                }

                Newsletter::query()
                    ->whereKey($nl->id)
                    ->update([
                        'failed_count' => DB::raw('failed_count + 1'),
                        'last_error' => $e->getMessage(),
                    ]);
            });

            // rethrow para que el worker aplique retry/backoff
            throw $e;
        }
    }

    private function tryFinalize(int $newsletterId): void
    {
        $nl = Newsletter::query()->find($newsletterId);
        if (!$nl || $nl->status !== 'processing') return;

        $done = ($nl->sent_count + $nl->failed_count) >= $nl->total_recipients;

        if ($done) {
            $finalStatus = ($nl->failed_count > 0) ? 'failed' : 'sent';

            Newsletter::query()->whereKey($nl->id)->update([
                'status' => $finalStatus,
                'completed_at' => now(),
            ]);

            Log::info('newsletter_finalized', [
                'id' => $nl->id,
                'status' => $finalStatus,
                'sent' => $nl->sent_count,
                'failed' => $nl->failed_count,
            ]);
        }
    }

}
