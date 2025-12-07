<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Absensi</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #1cabf3ff; padding: 8px; }
        th { background-color: #610ef1ff; color: white; }

        /* Warna background berdasarkan status */
        .hadir { background-color: #8df598; }   /* hijau */
        .sakit { background-color: #ff8a8a; }   /* merah */
        .izin  { background-color: #fff59d; }   /* kuning */
    </style>
</head>
<body>

<h1>Absensi</h1>
<a href="tambah.php">+ Tambah</a>
<br><br>

<table>
<thead>
<tr>
    <th>No</th>
    <th>NPM</th>
    <th>Nama Mahasiswa</th>
    <th>Kelas</th>
    <th>Status Kehadiran</th>
    <th>Bukti Foto</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$query = "SELECT * FROM absensi_ukri ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {

    // Tentukan class CSS
    $statusClass = strtolower($row['status_kehadiran']); 
?>
<tr class="<?php echo $statusClass; ?>">
    <td><?php echo $no; ?></td>
    <td><?php echo htmlspecialchars($row['npm']); ?></td>
    <td><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
    <td><?php echo htmlspecialchars($row['kelas']); ?></td>
    <td><?php echo htmlspecialchars($row['status_kehadiran']); ?></td>
    <td style="text-align: center;">
        <?php if (!empty($row['bukti_foto'])) { ?>
            <img src="gambar/<?php echo $row['bukti_foto']; ?>" style="width: 80px;">
        <?php } else { ?>
            <span>Tidak ada</span>
        <?php } ?>
    </td>
    <td>
        <a href="detail.php?id=<?php echo $row['id']; ?>">Detail</a> |
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
    </td>
</tr>
<?php
$no++;
}
?>
</tbody>
</table>

</body>
</html>

