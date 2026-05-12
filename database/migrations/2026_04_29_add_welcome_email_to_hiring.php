<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hiring', function (Blueprint $t) {
            if (! Schema::hasColumn('hiring', 'welcome_email_sent_at')) {
                $t->timestamp('welcome_email_sent_at')->nullable()->after('invitation_sent_to');
            }
            if (! Schema::hasColumn('hiring', 'welcome_email_sent_to')) {
                $t->string('welcome_email_sent_to')->nullable()->after('welcome_email_sent_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hiring', function (Blueprint $t) {
            $t->dropColumn(['welcome_email_sent_at','welcome_email_sent_to']);
        });
    }
};
