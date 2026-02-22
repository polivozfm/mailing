<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('firebase_uid', 128)->unique();
            $table->string('email')->unique();
            $table->string('name')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestampTz('last_login_at')->nullable();

            // claims útiles (no guardar token)
            $table->jsonb('firebase_claims')->nullable();

            $table->timestampsTz();

            $table->index(['is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
