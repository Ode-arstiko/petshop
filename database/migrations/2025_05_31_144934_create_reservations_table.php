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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelanggan')->constrained('customers')->onDelete('cascade');
            $table->foreignId('id_layanan')->constrained('services')->onDelete('cascade');
            $table->string('jadwal_reservasi');
            $table->enum('status', ['pending', 'confirmed', 'completed', 'canceled']);
            $table->integer('total_harga');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
