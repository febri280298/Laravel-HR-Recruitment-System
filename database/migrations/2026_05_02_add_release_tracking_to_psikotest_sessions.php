<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('psikotest_sessions', function (Blueprint $table) {
            // HRD me-release hasil ke kandidat (auto-grading-nya tetap jalan saat submit,
            // tapi candidate baru lihat hasilnya setelah HRD klik release)
            $table->timestamp('result_released_at')->nullable()->after('result');
            $table->unsignedBigInteger('released_by')->nullable()->after('result_released_at');
            $table->timestamp('result_email_sent_at')->nullable()->after('released_by');
            $table->string('result_email_sent_to')->nullable()->after('result_email_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('psikotest_sessions', function (Blueprint $table) {
            $table->dropColumn(['result_released_at','released_by','result_email_sent_at','result_email_sent_to']);
        });
    }
};
