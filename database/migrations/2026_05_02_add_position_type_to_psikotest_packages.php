<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('psikotest_packages', function (Blueprint $table) {
            // staff = khusus posisi staff (Manager, Supervisor)
            // non_staff = khusus posisi non-staff (Operator, dsb)
            // both = bisa dipakai keduanya
            $table->enum('position_type', ['staff', 'non_staff', 'both'])
                ->default('both')->after('category');
        });
    }

    public function down(): void
    {
        Schema::table('psikotest_packages', function (Blueprint $table) {
            $table->dropColumn('position_type');
        });
    }
};
