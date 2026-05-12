<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah index untuk kolom yang sering jadi WHERE/ORDER BY clause di HRD listings.
 * Tanpa index ini, query di pipeline screening/interview/MCU/etc. full-table-scan
 * begitu data sudah ribuan row.
 */
return new class extends Migration {
    public function up(): void {
        // applications: status (filter pipeline), applied_at (sort latest)
        $this->addIndexIfNotExists('applications', ['status'], 'applications_status_idx');
        $this->addIndexIfNotExists('applications', ['applied_at'], 'applications_applied_at_idx');

        // interviews: status + scheduled_at (untuk listing jadwal & filter active)
        $this->addIndexIfNotExists('interviews', ['status'], 'interviews_status_idx');
        $this->addIndexIfNotExists('interviews', ['scheduled_at'], 'interviews_scheduled_at_idx');

        // medical_checkups: status + scheduled_at
        $this->addIndexIfNotExists('medical_checkups', ['status'], 'medical_checkups_status_idx');
        $this->addIndexIfNotExists('medical_checkups', ['scheduled_at'], 'medical_checkups_scheduled_at_idx');

        // hiring: status (untuk filter offering_pending, accepted, rejected)
        $this->addIndexIfNotExists('hiring', ['status'], 'hiring_status_idx');

        // psikotest_sessions: status (untuk monitor live/completed)
        $this->addIndexIfNotExists('psikotest_sessions', ['status'], 'psikotest_sessions_status_idx');

        // assessments: status
        $this->addIndexIfNotExists('assessments', ['status'], 'assessments_status_idx');

        // screenings: result (filter passed/failed)
        $this->addIndexIfNotExists('screenings', ['result'], 'screenings_result_idx');
    }

    public function down(): void {
        $this->dropIndexIfExists('applications',       'applications_status_idx');
        $this->dropIndexIfExists('applications',       'applications_applied_at_idx');
        $this->dropIndexIfExists('interviews',         'interviews_status_idx');
        $this->dropIndexIfExists('interviews',         'interviews_scheduled_at_idx');
        $this->dropIndexIfExists('medical_checkups',   'medical_checkups_status_idx');
        $this->dropIndexIfExists('medical_checkups',   'medical_checkups_scheduled_at_idx');
        $this->dropIndexIfExists('hiring',             'hiring_status_idx');
        $this->dropIndexIfExists('psikotest_sessions', 'psikotest_sessions_status_idx');
        $this->dropIndexIfExists('assessments',        'assessments_status_idx');
        $this->dropIndexIfExists('screenings',         'screenings_result_idx');
    }

    private function addIndexIfNotExists(string $table, array $columns, string $indexName): void {
        if (!Schema::hasTable($table)) return;
        // Cek semua kolom ada
        foreach ($columns as $col) if (!Schema::hasColumn($table, $col)) return;
        try {
            Schema::table($table, function (Blueprint $t) use ($columns, $indexName) {
                $t->index($columns, $indexName);
            });
        } catch (\Throwable $e) {
            // index kemungkinan sudah ada — abaikan
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void {
        if (!Schema::hasTable($table)) return;
        try {
            Schema::table($table, fn(Blueprint $t) => $t->dropIndex($indexName));
        } catch (\Throwable $e) { /* not exist */ }
    }
};
