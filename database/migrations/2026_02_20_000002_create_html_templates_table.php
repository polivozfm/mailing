<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('html_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users');

            $table->string('name');
            $table->text('html_raw');        // original (auditoría interna)
            $table->text('html_sanitized');  // el único usado para render/email

            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['created_by']);
            $table->index(['deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('html_templates');
    }
};

