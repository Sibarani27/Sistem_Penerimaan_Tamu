<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('nama');
            $table->string('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('kategori', 30)->default('Lainnya');
            $table->unsignedSmallInteger('jumlah_orang')->default(1);
            $table->string('hadiah', 20)->default('Tidak Ada');
            $table->text('ucapan')->nullable();
            $table->timestamp('waktu_datang')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};