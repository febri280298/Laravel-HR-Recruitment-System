<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medical_checkups', function (Blueprint $t) {
            if (! Schema::hasColumn('medical_checkups', 'email_sent_to')) {
                $t->string('email_sent_to')->nullable()->after('email_sent_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('medical_checkups', function (Blueprint $t) {
            $t->dropColumn('email_sent_to');
        });
    }
};
