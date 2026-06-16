<!DOCTYPE html> 
<html> 
<head> 
    <title>Daftar Reservasi Hotel</title> 
    <style> 
        body { font-family: Arial; margin: 40px; } 
        table { width: 90%; border-collapse: collapse; } 
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; } 
        th { background-color: #f0f0f0; } 
    </style> 
</head> 
<body> 
    <h2>Daftar Reservasi Hotel</h2> 
 
    @if(session('success')) 
        <p style="color: green;">{{ session('success') }}</p> 
    @endif 
 
    <a href="/reservasis/tambah">Tambah Reservasi Baru</a><br><br> 
 
    <table> 
        <tr> 
             <th>ID</th> 
            <th>Nama Tamu</th> 
            <th>Nomor Kamar</th> 
            <th>Tanggal Check-in</th> 
            <th>Tanggal Check-out</th> 
            <th>Status Reservasi</th> 
            <th>Lama Menginap (Hari)</th>

        </tr> 
        @foreach($reservasis as $r) 
        <tr> 
            <td>{{ $r->id }}</td> 
            <td>{{ $r->nama_tamu }}</td> 
            <td>{{ $r->nomor_kamar }}</td> 
            <td>{{ $r->tanggal_check_in }}</td> 
            <td>{{ $r->tanggal_check_out }}</td> 
            <td>{{ $r->status_reservasi }}</td> 
            <td>{{ $r->lama_menginap }}</td>
        </tr> 
        @endforeach 
    </table> 
</body> 
</html>
