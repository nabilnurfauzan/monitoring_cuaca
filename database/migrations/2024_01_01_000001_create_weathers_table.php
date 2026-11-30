<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weathers', function (Blueprint $table) {
            $table->id();
            $table->string('location');
            $table->float('temperature');       // suhu (Celsius)
            $table->unsignedInteger('humidity'); // kelembapan (%)
            $table->float('wind_speed');         // kecepatan angin (km/jam)
            $table->string('condition');         // kondisi cuaca
            $table->dateTime('recorded_at');     // waktu pencatatan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weathers');
    }
};
