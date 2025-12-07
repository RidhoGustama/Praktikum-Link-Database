<?php
include 'koneksi.php';

// Validasi apakah ada ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query Secure: Ambil data absensi berdasarkan ID
    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if (!$data) {
        echo "<script>alert('Data absensi tidak ditemukan!');window.location='index.php';</script>";
        exit();
    }

} else {
    echo "<script>alert('Silakan pilih data terlebih dahulu.');window.location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Absensi - <?php echo $data['nama_mahasiswa']; ?></title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container {
            background-color: white;
            width: 60%;
            margin: auto;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            border-radius: 5px;
            overflow: hidden;
        }
        .gambar {
            float: left;
            width: 40%;
            text-align: center;
        }
        .gambar img {
            max-width: 100%;
            border-radius: 5px;
        }
        .info {
            float: right;
            width: 55%;
        }
        .status {
            color: #2980b9;
            font-size: 20px;
            font-weight: bold;
        }
        .tombol-kembali {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
        }
        .tombol-kembali:hover { background-color: #555; }
    </style>
</head>

<body>

<div class="container">
    <h1>Detail Absensi Mahasiswa</h1>
    <hr>

    <div class="gambar">
        <img src="gambar/<?php echo $data['bukti_foto']; ?>" 
             alt="<?php echo $data['nama_mahasiswa']; ?>">
    </div>

    <div class="info">
        <h2><?php echo htmlspecialchars($data['nama_mahasiswa']); ?></h2>

        <p><strong>NPM:</strong> <?php echo $data['npm']; ?></p>
        <p><strong>Kelas:</strong> <?php echo $data['kelas']; ?></p>

        <p class="status">
            Status: <?php echo $data['status_kehadiran']; ?>
        </p>

        <p><strong>ID Data:</strong> <?php echo $data['id']; ?></p>

        <a href="index.php" class="tombol-kembali">&laquo; Kembali ke Daftar</a>
    </div>
</div>

</body>
</html>
