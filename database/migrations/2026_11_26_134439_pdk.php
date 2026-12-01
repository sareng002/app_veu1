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
        Schema::create('pdk', function (Blueprint $table) {
            $table->id();
            $table->string("nik");
            $table->string("kk");
            $table->string("nama");
            $table->string("kelamin");
            $table->string("tempat_lahir");
            $table->date('tgl_lahir');
            $table->string("alamat");
            $table->string("pekerjaan");
            $table->string("agama");
            $table->string("pendidikan");
            $table->string("SHDK");
            $table->string("status");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
