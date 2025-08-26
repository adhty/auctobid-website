<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_admin', function (Blueprint $table) {
            $table->increments('id_admin');
            $table->string('nama_admin', 25);
            $table->string('username', 25)->unique();
            $table->string('password', 255);
            $table->string('email', 50)->unique();
            $table->unsignedInteger('id_level');
            $table->foreign('id_level')->references('id_level')->on('tb_level')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_admin');
    }
};
