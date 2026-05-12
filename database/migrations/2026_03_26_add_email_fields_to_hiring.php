<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hiring', function (Blueprint $table) {
            $table->boolean('email_sent')->default(false)->after('offering_notes');
            $table->timestamp('invitation_sent_at')->nullable()->after('email_sent');
            $table->string('invitation_sent_to')->nullable()->after('invitation_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('hiring', function (Blueprint $table) {
            $table->dropColumn(['email_sent', 'invitation_sent_at', 'invitation_sent_to']);
        });
    }
};
