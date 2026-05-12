<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proctor_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('psikotest_sessions')->cascadeOnDelete();
            $table->string('image_path');
            $table->boolean('face_detected')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('proctor_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('psikotest_sessions')->cascadeOnDelete();
            $table->enum('event_type', [
                'tab_hidden', 'tab_visible',
                'window_blur', 'window_focus',
                'copy_attempt', 'paste_attempt',
                'devtools_open', 'screenshot_attempt',
                'camera_denied', 'camera_error',
                'exam_started', 'exam_submitted',
            ]);
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::table('psikotest_sessions', function (Blueprint $table) {
            if (! Schema::hasColumn('psikotest_sessions', 'proctor_enabled')) {
                $table->boolean('proctor_enabled')->default(true)->after('notes');
            }
            if (! Schema::hasColumn('psikotest_sessions', 'violation_count')) {
                $table->unsignedInteger('violation_count')->default(0)->after('proctor_enabled');
            }
            if (! Schema::hasColumn('psikotest_sessions', 'camera_consent')) {
                $table->boolean('camera_consent')->default(false)->after('violation_count');
            }
            if (! Schema::hasColumn('psikotest_sessions', 'camera_consent_at')) {
                $table->timestamp('camera_consent_at')->nullable()->after('camera_consent');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proctor_activity_logs');
        Schema::dropIfExists('proctor_snapshots');

        Schema::table('psikotest_sessions', function (Blueprint $table) {
            $table->dropColumn(['proctor_enabled', 'violation_count', 'camera_consent', 'camera_consent_at']);
        });
    }
};
