<?php
include 'koneksi.php';

// Ambil data dari form
$nama   = $_POST['nama_mahasiswa'];
$npm    = $_POST['npm'];
$kelas  = $_POST['kelas'];
$status = $_POST['status_kehadiran'];

// Ambil file foto
$foto = $_FILES['bukti_foto']['name'];
$tmp  = $_FILES['bukti_foto']['tmp_name'];

// Jika foto diupload
if($foto != ""){
    // Pindahkan foto ke folder "gambar"
    $nama_foto_baru = rand(1,999) . "-" . $foto;
    move_uploaded_file($tmp, "gambar/" . $nama_foto_baru);
} else {
    $nama_foto_baru = ""; // jika tidak ada foto
}

// Query insert data
$query = "INSERT INTO absensi_ukri (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto)
          VALUES ('$nama', '$npm', '$kelas', '$status', '$nama_foto_baru')";

if(mysqli_query($koneksi, $query)){
    echo "<script>alert('Data absensi berhasil ditambah');window.location='index.php';</script>";
} else {
    echo "Gagal menambah data: " . mysqli_error($koneksi);
}
?>
