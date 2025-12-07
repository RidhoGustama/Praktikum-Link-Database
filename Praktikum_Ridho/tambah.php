<!DOCTYPE html>
<html>
<head>
    <title>Absensi</title>
</head>
<body>
    <h1>Form Absensi</h1>
    <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">

        
        <label>Nama Mahasiswa</label><br>
        <input type="text" name="nama_mahasiswa" required><br><br>

    
        <label>NPM</label><br>
        <input type="text" name="npm" required><br><br>

       
        <label>Kelas</label><br>
        <select name="kelas" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="10A">10A</option>
            <option value="10B">10B</option>
            <option value="10C">10C</option>
            <option value="10D">10D</option>
        </select>
        <br><br>

        
        <label>Status Kehadiran</label><br>
        <input type="radio" name="status_kehadiran" value="Hadir" required> Hadir<br>
        <input type="radio" name="status_kehadiran" value="Sakit"> Sakit<br>
        <input type="radio" name="status_kehadiran" value="Izin"> Izin<br><br>

        
        <label>Bukti Foto</label><br>
        <input type="file" name="bukti_foto" required><br><br>

        <button type="submit">Simpan Absensi</button>
    </form>
</body>
</html>
