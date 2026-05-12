<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinics', function (Blueprint $t) {
            $t->id();
            $t->string('name');                          // Nama RS/Klinik
            $t->string('code', 30)->unique();            // BTR, RSPP, dll
            $t->text('address')->nullable();
            $t->string('city')->nullable();
            $t->string('phone', 30)->nullable();
            $t->string('email')->nullable();
            $t->string('pic_name')->nullable();          // Contact person
            $t->string('pic_phone', 30)->nullable();
            $t->text('mcu_packages')->nullable();        // Paket MCU yang ditawarkan
            $t->decimal('price_mcu', 12, 2)->nullable(); // Harga indikatif
            $t->text('notes')->nullable();
            $t->enum('status', ['active','inactive'])->default('active');
            $t->timestamps();
            $t->softDeletes();
        });

        // Tambah relasi clinic_id di medical_checkups (opsional — tetap bisa input manual)
        Schema::table('medical_checkups', function (Blueprint $t) {
            if (! Schema::hasColumn('medical_checkups', 'clinic_id')) {
                $t->foreignId('clinic_id')->nullable()->after('scheduled_by')
                    ->constrained('clinics')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('medical_checkups', function (Blueprint $t) {
            if (Schema::hasColumn('medical_checkups', 'clinic_id')) {
                $t->dropForeign(['clinic_id']);
                $t->dropColumn('clinic_id');
            }
        });
        Schema::dropIfExists('clinics');
    }
};
