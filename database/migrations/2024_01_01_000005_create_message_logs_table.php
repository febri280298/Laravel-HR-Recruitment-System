<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_logs', function (Blueprint $table) {
            $table->id();
            // Nullable karena bisa juga pesan manual/non-kampanye
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('device_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient_phone');
            $table->text('message_body');
            $table->enum('type', ['text', 'image', 'document', 'video', 'audio'])->default('text');
            $table->enum('status', ['sent', 'delivered', 'read', 'failed'])->default('sent');
            // ID pesan dari WhatsApp (untuk tracking status via webhook)
            $table->string('wa_message_id')->nullable()->index();
            $table->text('error_log')->nullable();
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['campaign_id', 'status']);
            $table->index(['device_id', 'created_at']);
            $table->index('recipient_phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_logs');
    }
};
