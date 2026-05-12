<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->timestamp('invitation_sent_at')->nullable()->after('status');
            $table->string('invitation_sent_to')->nullable()->after('invitation_sent_at');
        });
    }
    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropColumn(['invitation_sent_at','invitation_sent_to']);
        });
    }
};
