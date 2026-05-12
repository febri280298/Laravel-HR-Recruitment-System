<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medical_checkups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->foreignId('scheduled_by')->constrained('users')->onDelete('cascade');
            $table->date('scheduled_date');
            $table->string('clinic_name')->nullable();
            $table->text('clinic_address')->nullable();
            $table->string('clinic_phone')->nullable();
            $table->enum('status', ['scheduled','in_progress','completed','cancelled'])->default('scheduled');
            $table->enum('result', ['fit','fit_with_notes','unfit','pending'])->default('pending');
            $table->text('result_notes')->nullable();
            $table->string('result_document')->nullable(); // upload surat hasil MCU
            $table->boolean('email_sent')->default(false);
            $table->timestamp('email_sent_at')->nullable();
            $table->text('candidate_notes')->nullable(); // catatan untuk kandidat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_checkups');
    }
};
