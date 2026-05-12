<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("SET FOREIGN_KEY_CHECKS=0");
        DB::statement("ALTER TABLE applications MODIFY COLUMN status ENUM(
            'applied',
            'doc_screening','doc_screening_passed',
            'pre_interview','pre_interview_passed',
            'interview_user','interview_user_passed',
            'psikotest','psikotest_passed',
            'interview_hr','interview_hr_passed',
            'interview_passed',
            'medical','medical_passed',
            'contract',
            'screening','screening_passed',
            'assessment','assessment_passed',
            'staff_medical','staff_medical_passed',
            'offering','offering_accepted',
            'staff_contract',
            'offered','hired','rejected','withdrawn'
        ) NOT NULL DEFAULT 'applied'");
        DB::statement("SET FOREIGN_KEY_CHECKS=1");

        // Tambah kolom offering letter ke hiring table
        if (!Schema::hasColumn('hiring','offering_letter_path')) {
            Schema::table('hiring', function($t) {
                $t->string('offering_letter_path')->nullable();
                $t->date('offering_date')->nullable();
                $t->date('offering_expires')->nullable();
                $t->text('offering_notes')->nullable();
                $t->decimal('offered_salary',15,2)->nullable();
                $t->string('position_type')->nullable(); // staff/non-staff
            });
        }
    }
    public function down(): void {}
};
