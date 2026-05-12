<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('applicant_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('applicant_profiles','religion'))        $table->string('religion', 30)->nullable()->after('gender');
            if (!Schema::hasColumn('applicant_profiles','marital_status'))  $table->string('marital_status', 30)->nullable()->after('religion');
            if (!Schema::hasColumn('applicant_profiles','blood_type'))      $table->string('blood_type', 5)->nullable()->after('marital_status');
            if (!Schema::hasColumn('applicant_profiles','height_cm'))       $table->unsignedSmallInteger('height_cm')->nullable()->after('blood_type');
            if (!Schema::hasColumn('applicant_profiles','weight_kg'))       $table->unsignedSmallInteger('weight_kg')->nullable()->after('height_cm');
            if (!Schema::hasColumn('applicant_profiles','nationality'))     $table->string('nationality', 30)->nullable()->after('weight_kg');
        });
    }
    public function down(): void {
        Schema::table('applicant_profiles', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('applicant_profiles','religion')       ? 'religion'       : null,
                Schema::hasColumn('applicant_profiles','marital_status') ? 'marital_status' : null,
                Schema::hasColumn('applicant_profiles','blood_type')     ? 'blood_type'     : null,
                Schema::hasColumn('applicant_profiles','height_cm')      ? 'height_cm'      : null,
                Schema::hasColumn('applicant_profiles','weight_kg')      ? 'weight_kg'      : null,
                Schema::hasColumn('applicant_profiles','nationality')    ? 'nationality'    : null,
            ]));
        });
    }
};
