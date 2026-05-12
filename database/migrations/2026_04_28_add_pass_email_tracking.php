<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Doc screening: lacak email "lolos" ────────────────
        Schema::table('screenings', function (Blueprint $t) {
            if (! Schema::hasColumn('screenings', 'pass_email_sent_at')) {
                $t->timestamp('pass_email_sent_at')->nullable()->after('score');
            }
            if (! Schema::hasColumn('screenings', 'pass_email_sent_to')) {
                $t->string('pass_email_sent_to')->nullable()->after('pass_email_sent_at');
            }
        });

        // ── Interview results: lacak email "lolos" hasil interview ────
        Schema::table('interview_results', function (Blueprint $t) {
            if (! Schema::hasColumn('interview_results', 'pass_email_sent_at')) {
                $t->timestamp('pass_email_sent_at')->nullable()->after('notes');
            }
            if (! Schema::hasColumn('interview_results', 'pass_email_sent_to')) {
                $t->string('pass_email_sent_to')->nullable()->after('pass_email_sent_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('screenings', function (Blueprint $t) {
            $t->dropColumn(['pass_email_sent_at','pass_email_sent_to']);
        });
        Schema::table('interview_results', function (Blueprint $t) {
            $t->dropColumn(['pass_email_sent_at','pass_email_sent_to']);
        });
    }
};
