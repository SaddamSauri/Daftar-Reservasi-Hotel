<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void 
{ 
    Schema::create('reservasis', function (Blueprint $table) { 
        $table->id(); 
        $table->string('nama_tamu'); 
        $table->integer('nomor_kamar'); 
        $table->date('tanggal_check_in'); 
        $table->date('tanggal_check_out'); 
        $table->string('status_reservasi'); // Dipesan, Check-in, Selesai 
        $table->timestamps(); 
    }); 
} 

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reservasis');
    }
};
