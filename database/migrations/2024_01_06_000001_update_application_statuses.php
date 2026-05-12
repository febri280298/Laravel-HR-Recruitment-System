<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        // Modify status enum to support full non-staff flow
        DB::statement("ALTER TABLE applications MODIFY COLUMN status ENUM(
            'applied',
            'doc_screening',
            'doc_screening_passed',
            'pre_interview',
            'pre_interview_passed',
            'psikotest',
            'psikotest_passed',
            'interview',
            'interview_hr_passed',
            'interview_passed',
            'medical',
            'medical_passed',
            'contract',
            'screening',
            'screening_passed',
            'assessment',
            'offered',
            'hired',
            'rejected',
            'withdrawn'
        ) NOT NULL DEFAULT 'applied'");

        // Add interview_type for pre_interview
        DB::statement("ALTER TABLE interviews MODIFY COLUMN interview_type ENUM('pre_screening','hr','user','technical','final','panel') NOT NULL DEFAULT 'hr'");
    }

    public function down(): void {}
};
