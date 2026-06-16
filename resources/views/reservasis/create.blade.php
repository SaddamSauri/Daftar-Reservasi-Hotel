<!DOCTYPE html> 
<html> 
<head> 
    <title>Tambah Reservasi</title> 
    <style> 
        body { font-family: Arial; margin: 40px; } 
        form { width: 400px; } 
        input, select { width: 100%; padding: 8px; margin-bottom: 10px; } 
        button { padding: 8px 16px; } 
        .success { color: green; } 
    </style> 
</head> 
<body> 
    <h2>Form Tambah Reservasi Hotel</h2> 
 
    @if(session('success')) 
        <p class="success">{{ session('success') }}</p> 
    @endif 
    <form action="/reservasis" method="POST"> 
        @csrf 
        <label>Nama Tamu:</label> 
        <input type="text" name="nama_tamu"> 
 
        <label>Nomor Kamar:</label> 
        <input type="number" name="nomor_kamar"> 
 
        <label>Tanggal Check-in:</label> 
        <input type="date" name="tanggal_check_in"> 
 
        <label>Tanggal Check-out:</label> 
        <input type="date" name="tanggal_check_out"> 
 
        <label>Status Reservasi:</label> 
        <select name="status_reservasi"> 
            <option value="Dipesan">Dipesan</option> 
            <option value="Check-in">Check-in</option> 
            <option value="Selesai">Selesai</option> 
        </select> 
 
        <button type="submit">Simpan</button> 
    </form> 
 
    <a href="/reservasis">Lihat Daftar Reservasi</a> 
</body> 
</html>