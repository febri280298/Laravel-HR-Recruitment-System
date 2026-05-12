<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('hiring', function (Blueprint $table) {
            // Tambah contract_type jika belum ada
            if (!Schema::hasColumn('hiring', 'contract_type')) {
                $table->string('contract_type')->nullable()->after('notes');
            }
            // Tambah kolom signature
            if (!Schema::hasColumn('hiring', 'candidate_signature')) {
                $table->text('candidate_signature')->nullable()->after('contract_type');
            }
            if (!Schema::hasColumn('hiring', 'signed_at')) {
                $table->timestamp('signed_at')->nullable()->after('candidate_signature');
            }
            if (!Schema::hasColumn('hiring', 'sign_token')) {
                $table->string('sign_token')->nullable()->after('signed_at');
            }
            if (!Schema::hasColumn('hiring', 'contract_sent')) {
                $table->boolean('contract_sent')->default(false)->after('sign_token');
            }
        });
    }
    public function down(): void {
        Schema::table('hiring', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('hiring','candidate_signature') ? 'candidate_signature' : null,
                Schema::hasColumn('hiring','signed_at')           ? 'signed_at'           : null,
                Schema::hasColumn('hiring','sign_token')          ? 'sign_token'          : null,
                Schema::hasColumn('hiring','contract_sent')       ? 'contract_sent'       : null,
                Schema::hasColumn('hiring','contract_type')       ? 'contract_type'       : null,
            ]));
        });
    }
};
