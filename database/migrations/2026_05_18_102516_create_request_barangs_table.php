<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_barang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('type')->nullable();
            $table->integer('jumlah');
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['Request', 'On Going', 'Done'])->default('Request');
            $table->string('source')->default('manual');
            $table->foreignId('id_barang')->nullable()->constrained('barang')->nullOnDelete();
            $table->timestamp('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_barang');
    }
};
