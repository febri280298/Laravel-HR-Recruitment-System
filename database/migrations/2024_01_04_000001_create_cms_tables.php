<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cms_contents', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();        // hero_title, hero_subtitle, about_text, dll
            $t->string('section');              // hero, about, features, cta, footer, company
            $t->string('type')->default('text'); // text, textarea, image, color, url
            $t->text('value')->nullable();
            $t->string('label');                // label untuk form admin
            $t->integer('order')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('cms_contents'); }
};
