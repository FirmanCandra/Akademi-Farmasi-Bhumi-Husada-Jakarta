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
        Schema::create('tendiks', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('email')->nullable();
            $t->string('kontak')->nullable();
            $t->string('foto')->nullable();
            $t->string('jabatan_fungsional')->nullable();
            $t->string('pendidikan_tertinggi')->nullable();
            $t->string('fokus_keilmuan')->nullable();
            $t->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tendiks');
    }
};
