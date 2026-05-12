<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Hapus semua data pelamar agar ENUM bisa diubah bersih
        DB::statement("SET FOREIGN_KEY_CHECKS=0");
        DB::statement("TRUNCATE TABLE application_status_logs");
        DB::statement("TRUNCATE TABLE interview_results");
        DB::statement("TRUNCATE TABLE interviews");
        DB::statement("TRUNCATE TABLE psikotest_sessions");
        DB::statement("TRUNCATE TABLE medical_checkups");
        DB::statement("TRUNCATE TABLE hiring");
        DB::statement("TRUNCATE TABLE applications");
        DB::statement("SET FOREIGN_KEY_CHECKS=1");

        DB::statement("ALTER TABLE applications MODIFY COLUMN status ENUM(
            'applied',
            'doc_screening',
            'doc_screening_passed',
            'pre_interview',
            'pre_interview_passed',
            'interview_user',
            'interview_user_passed',
            'psikotest',
            'psikotest_passed',
            'interview_hr',
            'interview_hr_passed',
            'interview_passed',
            'medical',
            'medical_passed',
            'contract',
            'offered',
            'hired',
            'rejected'
        ) NOT NULL DEFAULT 'applied'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE applications MODIFY COLUMN status ENUM(
            'applied','doc_screening','doc_screening_passed',
            'pre_interview','pre_interview_passed',
            'psikotest','psikotest_passed',
            'interview','interview_hr_passed','interview_passed',
            'medical','medical_passed','contract','offered','hired','rejected'
        ) NOT NULL DEFAULT 'applied'");
    }
};
