<?php
// ============================================================
// Migration: tabel wa_notification_templates
// Menyimpan template pesan WA per event recruitment
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * wa_notification_templates
         * Template WA per event/tahap recruitment.
         * Dikelola HRD lewat Admin panel.
         *
         * Variabel yang bisa dipakai di body:
         *  {nama}         — nama pelamar
         *  {posisi}       — nama posisi yang dilamar
         *  {tanggal}      — tanggal jadwal (interview/MCU)
         *  {waktu}        — jam jadwal
         *  {lokasi}       — lokasi / link meet
         *  {link}         — link dinamis (TTD, offering confirm, psikotest)
         *  {perusahaan}   — nama perusahaan
         *  {deadline}     — batas waktu konfirmasi
         */
        Schema::create('wa_notification_templates', function (Blueprint $table) {
            $table->id();

            // Event yang memicu notifikasi ini
            // Nilai disesuaikan dengan status aplikasi & flow controller
            $table->string('event')->unique();
            /*
              Daftar event yang tersedia:
              ── Non-Staff ──────────────────────────────
              ns_doc_screening_passed       → Lulus screening dokumen
              ns_doc_screening_rejected     → Tidak lulus screening dokumen
              ns_pre_interview_scheduled    → Undangan pre-interview HR
              ns_interview_user_scheduled   → Undangan interview user
              ns_psikotest_assigned         → Link psikotest CBT
              ns_interview_hr_scheduled     → Undangan interview HR
              ns_medical_scheduled          → Jadwal & lokasi MCU
              ns_contract_issued            → Kontrak diterbitkan, diterima
              ── Staff ──────────────────────────────────
              st_screening_rejected         → Tidak lulus pre-screening
              st_interview_hr_scheduled     → Undangan interview HR staff
              st_interview_user_scheduled   → Undangan interview user staff
              st_assessment_assigned        → Link assessment CBT
              st_medical_scheduled          → Jadwal MCU staff
              st_offering_sent              → Offering letter + link konfirmasi
              st_contract_sign_request      → Link TTD kontrak online
              st_hired                      → Diterima, info onboarding
              ── Shared ─────────────────────────────────
              reminder_interview            → Reminder H-1 interview
              reminder_medical              → Reminder H-1 MCU
              reminder_contract_sign        → Reminder deadline TTD kontrak
              otp_registration              → OTP saat registrasi
              application_received          → Konfirmasi lamaran masuk
            */

            $table->string('name');                   // label ramah: "Undangan Interview HR Staff"
            $table->enum('position_type', ['staff', 'non_staff', 'all'])->default('all');
            $table->text('body');                     // isi pesan WA dengan variabel {nama}, {tanggal}, dll
            $table->boolean('is_active')->default(true);
            // Apakah pesan ini dikirim otomatis saat event terjadi, atau manual
            $table->boolean('auto_send')->default(true);
            $table->timestamps();

            $table->index(['event', 'is_active']);
        });

        /**
         * wa_notifications
         * Log notifikasi WA yang dipicu oleh sistem recruitment.
         * Setiap baris = satu pengiriman WA ke satu pelamar dari satu event.
         *
         * Berbeda dari message_logs (log mentah per pesan dari device),
         * tabel ini menyimpan konteks bisnis: dari event apa, untuk aplikasi mana.
         */
        Schema::create('wa_notifications', function (Blueprint $table) {
            $table->id();

            // Konteks rekrutmen
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->string('event');                  // event yang memicu (sama dengan wa_notification_templates.event)
            $table->string('recipient_phone');        // nomor HP pelamar saat dikirim (snapshot)
            $table->text('message_body');             // pesan setelah variabel di-resolve

            // Relasi ke WA Blast engine
            $table->foreignId('device_id')->nullable()->constrained('devices')->nullOnDelete();
            $table->string('wa_message_id')->nullable()->index(); // ID dari library WA untuk tracking
            $table->foreignId('message_log_id')->nullable()->constrained('message_logs')->nullOnDelete();

            // Status pengiriman
            $table->enum('status', ['pending', 'sent', 'delivered', 'read', 'failed'])->default('pending');
            $table->text('error_message')->nullable();

            // Siapa yang memicu (null = otomatis oleh sistem)
            $table->foreignId('triggered_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['application_id', 'event']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_notifications');
        Schema::dropIfExists('wa_notification_templates');
    }
};
