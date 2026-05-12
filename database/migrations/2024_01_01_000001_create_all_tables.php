<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {

        // ROLES
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // USERS
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('nik', 16)->nullable()->unique();
            $table->foreignId('role_id')->default(3)->constrained('roles');
            $table->string('password');
            $table->enum('status', ['active','inactive','suspended'])->default('active');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        // DEPARTMENTS
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->text('description')->nullable();
            $table->foreignId('head_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['active','inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });

        // JOB CATEGORIES
        Schema::create('job_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // JOB POSITIONS
        Schema::create('job_positions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('code')->unique();
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('job_categories')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->enum('employment_type', ['full_time','part_time','contract','internship'])->default('full_time');
            $table->enum('work_type', ['onsite','remote','hybrid'])->default('onsite');
            $table->string('location')->nullable();
            $table->integer('quota')->default(1);
            $table->decimal('salary_min', 15, 2)->nullable();
            $table->decimal('salary_max', 15, 2)->nullable();
            $table->date('open_date')->nullable();
            $table->date('close_date')->nullable();
            $table->enum('status', ['draft','active','closed','paused'])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // JOB REQUIREMENTS
        Schema::create('job_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_position_id')->constrained('job_positions')->onDelete('cascade');
            $table->string('requirement_type')->default('general');
            $table->text('description');
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();
        });

        // JOB SKILLS
        Schema::create('job_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_position_id')->constrained('job_positions')->onDelete('cascade');
            $table->string('skill_name');
            $table->string('level')->nullable();
            $table->boolean('is_mandatory')->default(false);
            $table->integer('weight')->default(1);
            $table->timestamps();
        });

        // APPLICANT PROFILES
        Schema::create('applicant_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('phone', 20)->nullable();
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male','female','other'])->nullable();
            $table->string('photo')->nullable();
            $table->string('ktp_scan_path')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('website_url')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        // APPLICANT ADDRESSES
        Schema::create('applicant_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('address_type', ['ktp','domicile','other'])->default('domicile');
            $table->text('address');
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        // APPLICANT DOCUMENTS
        Schema::create('applicant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('document_type', ['cv','ktp','ijazah','transkrip','sertifikat','portfolio','other']);
            $table->string('document_name');
            $table->string('file_path');
            $table->bigInteger('file_size')->nullable();
            $table->timestamps();
        });

        // APPLICANT SKILLS
        Schema::create('applicant_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('skill_name');
            $table->enum('skill_level', ['basic','intermediate','advanced'])->default('basic');
            $table->integer('years_experience')->nullable();
            $table->timestamps();
            $table->unique(['user_id','skill_name']);
        });

        // APPLICANT EDUCATION
        Schema::create('applicant_education', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('education_level', ['sd','smp','sma','smk','d1','d2','d3','d4','s1','s2','s3']);
            $table->string('institution_name');
            $table->string('field_of_study')->nullable();
            $table->integer('graduation_year')->nullable();
            $table->decimal('gpa', 4, 2)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // APPLICANT EXPERIENCE
        Schema::create('applicant_experience', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('company_name');
            $table->string('position_title');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->timestamps();
        });

        // APPLICATIONS
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('job_position_id')->constrained('job_positions')->onDelete('cascade');
            $table->enum('status', ['applied','screening','interview','assessment','offered','hired','rejected','withdrawn'])->default('applied');
            $table->text('cover_letter')->nullable();
            $table->decimal('ranking_score', 5, 2)->nullable();
            $table->integer('ranking_position')->nullable();
            $table->timestamp('applied_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id','job_position_id']);
        });

        // APPLICATION STATUS LOGS
        Schema::create('application_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('notes')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // APPLICATION DOCUMENTS
        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->string('document_name');
            $table->string('file_path');
            $table->string('document_type')->default('other');
            $table->timestamps();
        });

        // SCREENINGS
        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->foreignId('screened_by')->constrained('users');
            $table->enum('result', ['passed','failed','on_hold'])->default('on_hold');
            $table->text('notes')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->timestamps();
        });

        // SCREENING NOTES
        Schema::create('screening_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_id')->constrained('screenings')->onDelete('cascade');
            $table->text('note');
            $table->foreignId('added_by')->constrained('users');
            $table->timestamps();
        });

        // INTERVIEWS
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->timestamp('scheduled_at');
            $table->enum('interview_type', ['hr','technical','user','final','panel'])->default('hr');
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled','completed','cancelled','rescheduled'])->default('scheduled');
            $table->timestamps();
        });

        // INTERVIEW PANELS
        Schema::create('interview_panels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_id')->constrained('interviews')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });

        // INTERVIEW RESULTS
        Schema::create('interview_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_id')->constrained('interviews')->onDelete('cascade');
            $table->foreignId('interviewer_id')->constrained('users');
            $table->decimal('total_score', 5, 2)->default(0);
            $table->decimal('communication_score', 5, 2)->default(0);
            $table->decimal('technical_score', 5, 2)->default(0);
            $table->decimal('attitude_score', 5, 2)->default(0);
            $table->enum('recommendation', ['pass','fail','hold'])->default('hold');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // ASSESSMENTS
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->string('title');
            $table->string('assessment_type')->default('written');
            $table->timestamp('scheduled_at')->nullable();
            $table->enum('status', ['pending','scheduled','completed','cancelled'])->default('pending');
            $table->timestamps();
        });

        // ASSESSMENT RESULTS
        Schema::create('assessment_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->onDelete('cascade');
            $table->decimal('score', 5, 2)->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->enum('result', ['passed','failed','on_hold'])->default('on_hold');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // OFFERS
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->decimal('offered_salary', 15, 2)->nullable();
            $table->date('start_date')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending','accepted','rejected','expired'])->default('pending');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        // HIRING
        Schema::create('hiring', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->date('start_date')->nullable();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('job_position_id')->nullable()->constrained('job_positions')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // CANDIDATE RANKINGS
        Schema::create('candidate_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->foreignId('job_position_id')->constrained('job_positions')->onDelete('cascade');
            $table->decimal('total_score', 5, 2)->default(0);
            $table->decimal('education_score', 5, 2)->default(0);
            $table->decimal('experience_score', 5, 2)->default(0);
            $table->decimal('assessment_score', 5, 2)->default(0);
            $table->decimal('interview_score', 5, 2)->default(0);
            $table->decimal('skill_match_score', 5, 2)->default(0);
            $table->integer('rank_position')->nullable();
            $table->timestamps();
        });

        // NOTIFICATIONS
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('type')->default('info');
            $table->boolean('is_read')->default(false);
            $table->string('action_url')->nullable();
            $table->timestamps();
        });

        // ACTIVITY LOGS
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('description');
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('ip_address', 50)->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        // SYSTEM SETTINGS
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('candidate_rankings');
        Schema::dropIfExists('hiring');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('assessment_results');
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('interview_results');
        Schema::dropIfExists('interview_panels');
        Schema::dropIfExists('interviews');
        Schema::dropIfExists('screening_notes');
        Schema::dropIfExists('screenings');
        Schema::dropIfExists('application_documents');
        Schema::dropIfExists('application_status_logs');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('applicant_experience');
        Schema::dropIfExists('applicant_education');
        Schema::dropIfExists('applicant_skills');
        Schema::dropIfExists('applicant_documents');
        Schema::dropIfExists('applicant_addresses');
        Schema::dropIfExists('applicant_profiles');
        Schema::dropIfExists('job_skills');
        Schema::dropIfExists('job_requirements');
        Schema::dropIfExists('job_positions');
        Schema::dropIfExists('job_categories');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};
