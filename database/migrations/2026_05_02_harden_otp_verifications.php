<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('otp_verifications', function (Blueprint $table) {
            if (!Schema::hasColumn('otp_verifications', 'attempts')) {
                $table->unsignedTinyInteger('attempts')->default(0)->after('used');
            }
            if (!Schema::hasColumn('otp_verifications', 'locked_until')) {
                $table->timestamp('locked_until')->nullable()->after('attempts');
            }
            if (!Schema::hasColumn('otp_verifications', 'request_ip')) {
                $table->string('request_ip', 64)->nullable()->after('locked_until');
            }
        });

        // Drop single-column 'email' index, add composite for the verify() WHERE clause
        try {
            Schema::table('otp_verifications', function (Blueprint $table) {
                $table->dropIndex(['email']);
            });
        } catch (\Throwable $e) { /* index may not exist on fresh install */ }

        Schema::table('otp_verifications', function (Blueprint $table) {
            $table->index(['email', 'used', 'expires_at'], 'otp_email_used_expires_idx');
        });
    }

    public function down(): void
    {
        Schema::table('otp_verifications', function (Blueprint $table) {
            try { $table->dropIndex('otp_email_used_expires_idx'); } catch (\Throwable $e) {}
            $table->dropColumn(array_filter([
                Schema::hasColumn('otp_verifications','attempts')     ? 'attempts'     : null,
                Schema::hasColumn('otp_verifications','locked_until') ? 'locked_until' : null,
                Schema::hasColumn('otp_verifications','request_ip')   ? 'request_ip'   : null,
            ]));
            $table->index('email');
        });
    }
};
