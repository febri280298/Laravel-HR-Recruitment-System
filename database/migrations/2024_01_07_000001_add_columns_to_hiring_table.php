<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('hiring', function (Blueprint $table) {
            if (!Schema::hasColumn('hiring', 'hired_by')) {
                $table->foreignId('hired_by')->nullable()->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('hiring', 'position')) {
                $table->string('position')->nullable();
            }
            if (!Schema::hasColumn('hiring', 'salary')) {
                $table->decimal('salary', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('hiring', 'status')) {
                $table->enum('status', ['pending','accepted','rejected'])->default('pending');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hiring', function (Blueprint $table) {
            $table->dropColumn(['hired_by','position','salary','status']);
        });
    }
};
