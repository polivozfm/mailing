<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('template_id')->constrained('html_templates');

            $table->string('subject');
            $table->timestampTz('date_send')->index();

            // recipients JSONB: [{ "email": "...", "name": "..." }, ...]
            $table->jsonb('recipients')->default('[]');

            // pending | processing | sent | failed
            $table->string('status', 32)->index();

            $table->unsignedBigInteger('total_recipients')->default(0);
            $table->unsignedBigInteger('sent_count')->default(0);
            $table->unsignedBigInteger('failed_count')->default(0);

            $table->timestampTz('processing_started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();

            $table->text('last_error')->nullable();

            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['status', 'date_send']);
            $table->index(['created_by']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletters');
    }
};

