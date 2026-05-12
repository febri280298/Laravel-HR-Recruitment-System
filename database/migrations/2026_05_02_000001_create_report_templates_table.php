<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pdf_templates', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50)->index();
            $table->string('slug', 120)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();

            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();

            $table->enum('paper_size', ['A4', 'A3', 'Letter', 'Legal', 'F4'])->default('A4');
            $table->enum('orientation', ['portrait', 'landscape'])->default('portrait');

            $table->longText('html')->nullable();
            $table->longText('css')->nullable();
            $table->longText('grapes_data')->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pdf_templates');
    }
};
