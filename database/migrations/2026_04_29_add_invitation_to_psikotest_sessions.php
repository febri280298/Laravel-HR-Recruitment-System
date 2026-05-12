<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('psikotest_sessions', function (Blueprint $t) {
            if (! Schema::hasColumn('psikotest_sessions', 'invitation_sent_at')) {
                $t->timestamp('invitation_sent_at')->nullable()->after('notes');
            }
            if (! Schema::hasColumn('psikotest_sessions', 'invitation_sent_to')) {
                $t->string('invitation_sent_to')->nullable()->after('invitation_sent_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('psikotest_sessions', function (Blueprint $t) {
            $t->dropColumn(['invitation_sent_at','invitation_sent_to']);
        });
    }
};
