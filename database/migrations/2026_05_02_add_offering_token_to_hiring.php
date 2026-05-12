<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('hiring', function (Blueprint $table) {
            if (!Schema::hasColumn('hiring', 'offering_token')) {
                $table->string('offering_token', 80)->nullable()->index();
            }
            if (!Schema::hasColumn('hiring', 'offering_token_expires_at')) {
                $table->timestamp('offering_token_expires_at')->nullable();
            }
        });
    }
    public function down(): void {
        Schema::table('hiring', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('hiring','offering_token')            ? 'offering_token'            : null,
                Schema::hasColumn('hiring','offering_token_expires_at') ? 'offering_token_expires_at' : null,
            ]));
        });
    }
};
