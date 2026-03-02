<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progres_perbaikan', function (Blueprint $table) {
            $table->id('id_progres');
            $table->unsignedBigInteger('id_aspirasi');
            $table->text('keterangan_progres');
            $table->integer('persentase')->default(0);
            $table->timestamps();

            $table->foreign('id_aspirasi')->references('id_aspirasi')->on('aspirasi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres_perbaikan');
    }
};
