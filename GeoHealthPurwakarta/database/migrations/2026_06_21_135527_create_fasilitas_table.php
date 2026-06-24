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
        Schema::create('fasilitas', function (Blueprint $table) {

            $table->id();

            $table->string('nama');

            $table->foreignId('jenis_id')
                ->constrained('jenis-fasilitas')
                ->cascadeOnDelete();

            $table->foreignId('kecamatan_id')
                ->constrained('kecamatan')
                ->cascadeOnDelete();

            $table->text('alamat');

            $table->string('telepon')->nullable();

            $table->decimal('latitude', 10, 7);

            $table->decimal('longitude', 10, 7);

            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
