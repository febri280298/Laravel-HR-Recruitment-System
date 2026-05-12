<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Composite indexes untuk query yang join+filter beberapa kolom sekaligus.
 * Single-column index dari migration 2026_05_02 sudah cover filter status saja;
 * yang ini cover pola whereHas + where status sekaligus (pipeline screening,
 * interview, MCU, hiring, dropdown master, dll).
 */
return new class extends Migration {
    public function up(): void {
        // applications: filter per job + status (HRD pipeline) & per user + status (applicant page)
        $this->addIndexIfNotExists('applications', ['job_position_id', 'status'], 'applications_job_status_idx');
        $this->addIndexIfNotExists('applications', ['user_id', 'status'], 'applications_user_status_idx');

        // screenings: whereHas('screenings', fn($q) => $q->where('result',...))
        $this->addIndexIfNotExists('screenings', ['application_id', 'result'], 'screenings_app_result_idx');

        // interviews: whereHas('interviews', fn($q) => $q->where('interview_type','user'))
        $this->addIndexIfNotExists('interviews', ['application_id', 'interview_type'], 'interviews_app_type_idx');

        // psikotest_sessions: cek session per applikasi + status
        $this->addIndexIfNotExists('psikotest_sessions', ['application_id', 'status'], 'psikotest_sessions_app_status_idx');

        // activity_logs: pseudo-polymorphic lookup + sort latest
        $this->addIndexIfNotExists('activity_logs', ['model_type', 'model_id'], 'activity_logs_model_idx');
        $this->addIndexIfNotExists('activity_logs', ['created_at'], 'activity_logs_created_at_idx');

        // companies: dropdown filter is_active=true (sangat sering, di hampir semua form)
        $this->addIndexIfNotExists('companies', ['is_active'], 'companies_is_active_idx');

        // users: filter status='active' di admin user list
        $this->addIndexIfNotExists('users', ['status'], 'users_status_idx');

        // notifications (project custom schema dengan is_read boolean): topbar count unread
        // Helper auto-skip kalau kolom tidak ada (untuk schema Laravel default pakai read_at)
        $this->addIndexIfNotExists('notifications', ['user_id', 'is_read'], 'notifications_user_read_idx');
    }

    public function down(): void {
        $this->dropIndexIfExists('applications',       'applications_job_status_idx');
        $this->dropIndexIfExists('applications',       'applications_user_status_idx');
        $this->dropIndexIfExists('screenings',         'screenings_app_result_idx');
        $this->dropIndexIfExists('interviews',         'interviews_app_type_idx');
        $this->dropIndexIfExists('psikotest_sessions', 'psikotest_sessions_app_status_idx');
        $this->dropIndexIfExists('activity_logs',      'activity_logs_model_idx');
        $this->dropIndexIfExists('activity_logs',      'activity_logs_created_at_idx');
        $this->dropIndexIfExists('companies',          'companies_is_active_idx');
        $this->dropIndexIfExists('users',              'users_status_idx');
        $this->dropIndexIfExists('notifications',      'notifications_user_read_idx');
    }

    private function addIndexIfNotExists(string $table, array $columns, string $indexName): void {
        if (!Schema::hasTable($table)) return;
        foreach ($columns as $col) if (!Schema::hasColumn($table, $col)) return;
        try {
            Schema::table($table, function (Blueprint $t) use ($columns, $indexName) {
                $t->index($columns, $indexName);
            });
        } catch (\Throwable $e) {
            // index sudah ada — abaikan
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void {
        if (!Schema::hasTable($table)) return;
        try {
            Schema::table($table, fn(Blueprint $t) => $t->dropIndex($indexName));
        } catch (\Throwable $e) { /* not exist */ }
    }
};
