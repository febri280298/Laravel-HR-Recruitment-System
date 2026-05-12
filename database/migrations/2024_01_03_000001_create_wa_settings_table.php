<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * wa_settings
         * Satu baris per key — dikelola Super Admin lewat panel settings.
         * Dibaca oleh WaNotificationService sebelum setiap pengiriman.
         *
         * Key yang wajib ada (di-seed otomatis):
         *  wa_enabled              → '1' / '0'   — master switch global
         *  wa_active_device_id     → ID device    — device default yang dipakai
         *
         * Key per event (auto_send):
         *  event_ns_doc_screening_passed    → '1' / '0'
         *  event_ns_doc_screening_rejected  → '1' / '0'
         *  event_ns_pre_interview_scheduled → '1' / '0'
         *  event_ns_interview_user_scheduled→ '1' / '0'
         *  event_ns_psikotest_assigned      → '1' / '0'
         *  event_ns_interview_hr_scheduled  → '1' / '0'
         *  event_ns_medical_scheduled       → '1' / '0'
         *  event_ns_contract_issued         → '1' / '0'
         *  event_st_screening_rejected      → '1' / '0'
         *  event_st_interview_hr_scheduled  → '1' / '0'
         *  event_st_interview_user_scheduled→ '1' / '0'
         *  event_st_assessment_assigned     → '1' / '0'
         *  event_st_medical_scheduled       → '1' / '0'
         *  event_st_offering_sent           → '1' / '0'
         *  event_st_contract_sign_request   → '1' / '0'
         *  event_st_hired                   → '1' / '0'
         *  event_reminder_interview         → '1' / '0'
         *  event_reminder_medical           → '1' / '0'
         *  event_reminder_contract_sign     → '1' / '0'
         */
        Schema::create('wa_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('label')->nullable();         // label ramah untuk ditampilkan di UI
            $table->string('group')->default('general'); // general | event_nonstaff | event_staff | event_reminder
            $table->string('type')->default('boolean');  // boolean | string | integer
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_settings');
    }
};
