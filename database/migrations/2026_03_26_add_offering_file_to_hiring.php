<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hiring', function (Blueprint $table) {
            $table->string('offering_file')->nullable()->after('offering_notes');
            $table->string('offering_file_name')->nullable()->after('offering_file');
        });
    }

    public function down(): void
    {
        Schema::table('hiring', function (Blueprint $table) {
            $table->dropColumn(['offering_file', 'offering_file_name']);
        });
    }
};
