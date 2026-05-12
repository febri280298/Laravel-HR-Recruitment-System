<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Update text "Pre-Interview" → "Psikotest" pada body email template
 * `ns_doc_screening_passed`. Flow non-staff baru: setelah doc screening,
 * tahap berikutnya adalah Psikotest, bukan Pre-Interview HR.
 *
 * Idempotent: jalankan str_replace yang aman walau dijalankan ulang.
 */
return new class extends Migration {
    public function up(): void
    {
        $tpl = DB::table('wa_notification_templates')
            ->where('event', 'ns_doc_screening_passed')
            ->first();

        if (! $tpl) {
            return; // template belum di-seed di prod, skip
        }

        $newBody = str_replace(
            ['jadwal Pre-Interview', 'jadwal Pre Interview', 'Pre-Interview HR', 'Pre Interview HR'],
            ['jadwal Psikotest',      'jadwal Psikotest',     'Psikotest',          'Psikotest'],
            $tpl->body ?? ''
        );

        if ($newBody !== $tpl->body) {
            DB::table('wa_notification_templates')
                ->where('event', 'ns_doc_screening_passed')
                ->update(['body' => $newBody, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Tidak ada rollback — perubahan label tidak destructive
        // dan sulit di-revert tanpa snapshot exact.
    }
};
