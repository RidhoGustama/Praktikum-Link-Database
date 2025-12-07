<?php
include 'koneksi.php';

$id               = $_POST['id'];
$nama             = $_POST['nama_mahasiswa'];
$npm              = $_POST['npm'];
$kelas            = $_POST['kelas'];
$status           = $_POST['status_kehadiran'];
$foto_baru        = $_FILES['bukti_foto']['name'];

// CEK: apakah mengganti foto atau tidak
if ($foto_baru != "") {

    $ekstensi_valid = ['png','jpg','jpeg'];
    $pecah = explode('.', $foto_baru);
    $ekstensi = strtolower(end($pecah));
    $tmp_file = $_FILES['bukti_foto']['tmp_name'];
    $acak = rand(1,999);
    $nama_foto_baru = $acak . '-' . $foto_baru;

    if (in_array($ekstensi, $ekstensi_valid)) {

        // ambil foto lama untuk dihapus
        $q = "SELECT bukti_foto FROM absensi_ukri WHERE id = ?";
        $s = $koneksi->prepare($q);
        $s->bind_param("i", $id);
        $s->execute();
        $foto_lama = $s->get_result()->fetch_assoc();
        $s->close();

        if ($foto_lama['bukti_foto'] != "" && file_exists("gambar/" . $foto_lama['bukti_foto'])) {
            unlink("gambar/" . $foto_lama['bukti_foto']);
        }

        // upload foto baru
        move_uploaded_file($tmp_file, "gambar/" . $nama_foto_baru);

        // update data + foto
        $query = "UPDATE absensi_ukri 
                  SET nama_mahasiswa=?, npm=?, kelas=?, status_kehadiran=?, bukti_foto=? 
                  WHERE id=?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sssssi", $nama, $npm, $kelas, $status, $nama_foto_baru, $id);

    } else {
        echo "<script>alert('Ekstensi file tidak valid');window.location='index.php';</script>";
        exit();
    }

} else {

    // update TANPA ganti foto
    $query = "UPDATE absensi_ukri 
              SET nama_mahasiswa=?, npm=?, kelas=?, status_kehadiran=?
              WHERE id=?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("ssssi", $nama, $npm, $kelas, $status, $id);
}

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
} else {
    die("Gagal update: " . $stmt->error);
}

$stmt->close();
?>
