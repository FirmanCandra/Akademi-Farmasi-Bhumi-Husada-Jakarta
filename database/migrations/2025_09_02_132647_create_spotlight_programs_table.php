<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spotlight_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->nullable()->unique();
            $table->string('icon_class')->nullable();     // contoh: "bi bi-people-fill"
            $table->string('excerpt', 300)->nullable();   // ringkasan di kartu
            $table->longText('content')->nullable();      // konten lengkap (kalau perlu)
            $table->string('button_text')->nullable();    // teks tombol
            $table->string('button_url')->nullable();     // url tombol
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spotlight_programs');
    }
};
