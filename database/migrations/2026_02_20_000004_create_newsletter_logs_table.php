<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('newsletter_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('newsletter_id')->constrained('newsletters');

            $table->string('recipient_email');
            $table->string('recipient_name')->nullable();

            // queued | sent | failed
            $table->string('status', 32)->index();

            $table->timestampTz('sent_at')->nullable();
            $table->text('error')->nullable();

            $table->timestampsTz();

            $table->index(['newsletter_id', 'recipient_email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_logs');
    }
};

