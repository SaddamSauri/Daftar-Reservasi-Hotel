<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservasiController extends Controller
{
    // Menampilkan form input data
    public function create()
    {
        return view('reservasis.create');
    }

    // Menyimpan data ke database
    public function store(Request $request)
    {
        // Validasi dasar
        /*$request->validate([
            'nama_tamu' => 'required',
            'nomor_kamar' => 'required|integer|min:100',
            'tanggal_check_in' => 'required|date',
            'tanggal_check_out' => 'required|date|after_or_equal:tanggal_check_in',
            'status_reservasi' => 'required'
        ]);*/

        // Validasi tambahan: check-out maksimal 30 hari
        $checkIn = strtotime($request->tanggal_check_in);
        $checkOut = strtotime($request->tanggal_check_out);
        $selisihHari = ($checkOut - $checkIn) / 60 / 60 / 24;

        if ($selisihHari > 30) {
            return back()->withErrors([
                'tanggal_check_out' => 'Tanggal check-out tidak boleh lebih dari 30 hari setelah check-in.'
            ])->withInput();
        }

        // Hitung lama menginap menggunakan Carbon
        $lama = Carbon::parse($request->tanggal_check_in)
                    ->diffInDays(Carbon::parse($request->tanggal_check_out));

        // Logika otomatis: jika check-in hari ini → status otomatis "Check-in"
        if (Carbon::parse($request->tanggal_check_in)->isToday()) {
            $status = "Check-in";
        } else {
            $status = $request->status_reservasi;
        }

        // Penyimpanan manual
        $r = new Reservasi();
        $r->nama_tamu = $request->nama_tamu;
        $r->nomor_kamar = $request->nomor_kamar;
        $r->tanggal_check_in = $request->tanggal_check_in;
        $r->tanggal_check_out = $request->tanggal_check_out;
        $r->status_reservasi = $request->status_reservasi;
        $r->lama_menginap = $lama;  
        $r->save();

        return redirect('/reservasis/tambah')
        ->with('success', 'Reservasi untuk ' . $request->nama_tamu . ' berhasil disimpan.');
    }
    
    // Menampilkan daftar data reservasi
    public function index()
    {
        $reservasis = Reservasi::all();
        return view('reservasis.index', compact('reservasis'));
    }
}
