<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Bank soal & paket test
        Schema::create('psikotest_packages', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->enum('category', ['intelligence','personality','logic','verbal','numerical','spatial'])->default('intelligence');
            $t->integer('duration_minutes')->default(60);
            $t->integer('passing_score')->default(60);
            $t->boolean('randomize_questions')->default(true);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        // Soal-soal
        Schema::create('psikotest_questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('package_id')->constrained('psikotest_packages')->cascadeOnDelete();
            $t->text('question');
            $t->enum('type', ['multiple_choice','true_false','essay'])->default('multiple_choice');
            $t->json('options')->nullable();        // ['A'=>'...','B'=>'...']
            $t->string('correct_answer')->nullable(); // null for essay
            $t->integer('points')->default(1);
            $t->integer('order')->default(0);
            $t->string('image')->nullable();
            $t->timestamps();
        });

        // Sesi test per kandidat
        Schema::create('psikotest_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('application_id')->constrained()->cascadeOnDelete();
            $t->foreignId('package_id')->constrained('psikotest_packages')->cascadeOnDelete();
            $t->foreignId('assigned_by')->constrained('users');
            $t->enum('status', ['pending','in_progress','completed','expired'])->default('pending');
            $t->timestamp('started_at')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamp('expires_at')->nullable();
            $t->integer('score')->nullable();
            $t->integer('total_correct')->nullable();
            $t->integer('total_questions')->nullable();
            $t->enum('result', ['pass','fail','pending'])->default('pending');
            $t->text('notes')->nullable();          // catatan HRD
            $t->timestamps();
        });

        // Jawaban per soal
        Schema::create('psikotest_answers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('session_id')->constrained('psikotest_sessions')->cascadeOnDelete();
            $t->foreignId('question_id')->constrained('psikotest_questions')->cascadeOnDelete();
            $t->text('answer')->nullable();
            $t->boolean('is_correct')->nullable();
            $t->integer('points_earned')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psikotest_answers');
        Schema::dropIfExists('psikotest_sessions');
        Schema::dropIfExists('psikotest_questions');
        Schema::dropIfExists('psikotest_packages');
    }
};
