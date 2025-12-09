<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pemains', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemain');
            $table->foreignId('klub_id')->constrained('klubs')->onDelete('cascade');
            $table->string('posisi');
            $table->integer('usia');
            $table->string('foto');
            $table->integer('gol')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemains');
    }
};