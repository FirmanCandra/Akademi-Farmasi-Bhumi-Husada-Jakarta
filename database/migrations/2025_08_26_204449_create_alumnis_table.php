<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('nim')->nullable()->unique();
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->string('prodi')->nullable();
            $t->year('angkatan')->nullable();
            $t->enum('status_verifikasi', ['pending', 'verified', 'rejected'])->default('pending');
            $t->string('pekerjaan')->nullable();
            $t->string('perusahaan')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
