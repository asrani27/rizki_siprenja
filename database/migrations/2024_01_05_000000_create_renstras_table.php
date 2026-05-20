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
        Schema::create('renstra', function (Blueprint $table) {
            $table->id();
            $table->string('nama_renstra');
            $table->text('program_kegiatan');
            $table->integer('tahun');
            $table->bigInteger('anggaran');
            $table->foreignId('bidang_id')->constrained('bidangs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('renstra');
    }
};