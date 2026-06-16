<?php

namespace App\Models; 
 
use Illuminate\Database\Eloquent\Model; 
 
class Reservasi extends Model 
{ 
    protected $fillable = [
        'nama_tamu',
        'nomor_kamar',
        'tanggal_check_in',
        'tanggal_check_out',
        'status_reservasi',
        'lama_menginap'
    ];
}