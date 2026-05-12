<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('hiring', function (Blueprint $table) {
            if (!Schema::hasColumn('hiring', 'signature_method')) {
                $table->string('signature_method', 16)->nullable()->after('candidate_signature'); // draw|type|upload
            }
            if (!Schema::hasColumn('hiring', 'signed_full_name')) {
                $table->string('signed_full_name')->nullable()->after('signature_method');
            }
            if (!Schema::hasColumn('hiring', 'signed_ip')) {
                $table->string('signed_ip', 64)->nullable()->after('signed_full_name');
            }
            if (!Schema::hasColumn('hiring', 'signed_user_agent')) {
                $table->string('signed_user_agent', 512)->nullable()->after('signed_ip');
            }
            if (!Schema::hasColumn('hiring', 'signature_hash')) {
                $table->string('signature_hash', 80)->nullable()->after('signed_user_agent');
            }
        });
    }
    public function down(): void {
        Schema::table('hiring', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('hiring','signature_method')  ? 'signature_method'  : null,
                Schema::hasColumn('hiring','signed_full_name')  ? 'signed_full_name'  : null,
                Schema::hasColumn('hiring','signed_ip')         ? 'signed_ip'         : null,
                Schema::hasColumn('hiring','signed_user_agent') ? 'signed_user_agent' : null,
                Schema::hasColumn('hiring','signature_hash')    ? 'signature_hash'    : null,
            ]));
        });
    }
};
