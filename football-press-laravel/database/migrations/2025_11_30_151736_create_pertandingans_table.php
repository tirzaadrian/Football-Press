<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pertandingans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('klub_home_id')->constrained('klubs')->onDelete('cascade');
            $table->foreignId('klub_away_id')->constrained('klubs')->onDelete('cascade');
            $table->integer('skor_home');
            $table->integer('skor_away');
            $table->date('tanggal');
            $table->string('liga');
            $table->text('highlight')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pertandingans');
    }
};