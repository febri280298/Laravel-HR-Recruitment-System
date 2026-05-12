<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->constrained()->restrictOnDelete();
            $table->string('name');
            // Template pesan dengan variabel: "Halo {nama}, pesanan {kode} siap dikirim!"
            $table->text('message_template');
            // Array path file media: ["/storage/media/image.jpg"]
            $table->json('media_files')->nullable();
            $table->enum('status', ['draft', 'scheduled', 'running', 'completed', 'failed', 'cancelled'])
                  ->default('draft');
            // Jeda antar pesan dalam detik untuk hindari banned
            $table->unsignedSmallInteger('delay_seconds')->default(3);
            $table->dateTime('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            // Statistik ringkas
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index('scheduled_at');
        });

        Schema::create('campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained()->restrictOnDelete();
            // Snapshot nomor HP saat kampanye dibuat (agar tidak berubah jika kontak diedit)
            $table->string('phone_number');
            // Snapshot pesan setelah variabel diganti (personalisasi)
            $table->text('resolved_message')->nullable();
            $table->enum('status', ['pending', 'queued', 'sent', 'delivered', 'read', 'failed'])
                  ->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['campaign_id', 'contact_id']);
            $table->index(['campaign_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_recipients');
        Schema::dropIfExists('campaigns');
    }
};
