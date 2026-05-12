<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('job_positions', function (Blueprint $t) {
            $t->enum('position_type', ['non_staff','staff'])->default('non_staff')->after('title');
        });
    }
    public function down(): void {
        Schema::table('job_positions', function (Blueprint $t) {
            $t->dropColumn('position_type');
        });
    }
};
