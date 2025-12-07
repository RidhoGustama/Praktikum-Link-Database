<?php
include 'koneksi.php';

// Validasi apakah ID ada di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query secure
    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Absensi</title>
</head>
<body>

<h1>Edit Data Absensi</h1>

<form method="POST" action="proses_edit.php" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

    <label>Nama Mahasiswa</label><br>
    <input type="text" name="nama_mahasiswa" required 
           value="<?php echo $data['nama_mahasiswa']; ?>"><br><br>

    <label>NPM</label><br>
    <input type="text" name="npm" required 
           value="<?php echo $data['npm']; ?>"><br><br>

    <label>Kelas</label><br>
    <select name="kelas" required>
        <option value="10A" <?php if($data['kelas']=='10A') echo 'selected'; ?>>10A</option>
        <option value="10B" <?php if($data['kelas']=='10B') echo 'selected'; ?>>10B</option>
        <option value="10C" <?php if($data['kelas']=='10C') echo 'selected'; ?>>10C</option>
         <option value="10D" <?php if($data['kelas']=='10D') echo 'selected'; ?>>10D</option>
    </select>
    <br><br>

    <label>Status Kehadiran</label><br>
    <input type="radio" name="status_kehadiran" value="Hadir" 
    <?php if($data['status_kehadiran']=='Hadir') echo 'checked'; ?>> Hadir <br>

    <input type="radio" name="status_kehadiran" value="Sakit" 
    <?php if($data['status_kehadiran']=='Sakit') echo 'checked'; ?>> Sakit <br>

    <input type="radio" name="status_kehadiran" value="Izin" 
    <?php if($data['status_kehadiran']=='Izin') echo 'checked'; ?>> Izin <br><br>

    <label>Foto Saat Ini</label><br>
    <img src="gambar/<?php echo $data['bukti_foto']; ?>" width="120px"><br><br>

    <label>Ganti Foto</label><br>
    <input type="file" name="bukti_foto"><br><br>

    <button type="submit">Update Data</button>

</form>

</body>
</html>
