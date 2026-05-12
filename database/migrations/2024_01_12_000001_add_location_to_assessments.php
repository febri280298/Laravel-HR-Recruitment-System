<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            if (!Schema::hasColumn('assessments','location'))
                $table->string('location')->nullable()->after('scheduled_at');
            if (!Schema::hasColumn('assessments','notes'))
                $table->text('notes')->nullable()->after('location');
        });
    }
    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropColumn(['location','notes']);
        });
    }
};
