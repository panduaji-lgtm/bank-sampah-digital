<?php
include 'koneksi.php';

// Fitur Update Status Pengajuan
if (isset($_POST['update_status'])) {
    $id_pengajuan = $_POST['id_pengajuan'];
    $status_baru  = $_POST['status'];

    $update_query = "UPDATE pengajuan_sampah SET status='$status_baru' WHERE id='$id_pengajuan'";
    mysqli_query($koneksi, $update_query);
}

// Ambil semua data dari database
$query_data = "SELECT * FROM pengajuan_sampah ORDER BY tanggal_pengajuan DESC";
$result     = mysqli_query($koneksi, $query_data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Bank Sampah Digital</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container-admin {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-top: 5px solid #16a34a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 0.9rem;
        }
        th {
            background-color: #f8fafc;
            color: #374151;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .badge-pending { background-color: #fef3c7; color: #92400e; }
        .badge-diproses { background-color: #dbeafe; color: #1e40af; }
        .badge-selesai { background-color: #dcfce7; color: #166534; }
        .select-status {
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .btn-update {
            padding: 4px 10px;
            background-color: #16a34a;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

    <div class="container-admin">
        <h2>📊 Dashboard Admin - Kelola Penjemputan Sampah</h2>
        <p>Daftar laporan pengajuan penjemputan sampah dari warga desa.</p>
        <a href="index.php" style="color: #16a34a; text-decoration: none; font-weight: bold;">← Kembali ke Form Warga</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Warga</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Kategori</th>
                    <th>Berat</th>
                    <th>Status</th>
                    <th>Aksi Admin</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { 
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pengajuan'])); ?></td>
                    <td><strong><?php echo htmlspecialchars($row['nama_warga']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                    <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                    <td><?php echo htmlspecialchars($row['jenis_sampah']); ?></td>
                    <td><?php echo $row['estimasi_berat']; ?> Kg</td>
                    <td>
                        <?php 
                            $status = $row['status'];
                            $badge_class = 'badge-pending';
                            if ($status == 'Diproses') $badge_class = 'badge-diproses';
                            if ($status == 'Selesai') $badge_class = 'badge-selesai';
                        ?>
                        <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                    </td>
                    <td>
                        <form action="admin.php" method="POST" style="display: flex; gap: 5px;">
                            <input type="hidden" name="id_pengajuan" value="<?php echo $row['id']; ?>">
                            <select name="status" class="select-status">
                                <option value="Pending" <?php if($status=='Pending') echo 'selected'; ?>>Pending</option>
                                <option value="Diproses" <?php if($status=='Diproses') echo 'selected'; ?>>Diproses</option>
                                <option value="Selesai" <?php if($status=='Selesai') echo 'selected'; ?>>Selesai</option>
                            </select>
                            <button type="submit" name="update_status" class="btn-update">Ubah</button>
                        </form>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='9' style='text-align:center;'>Belum ada pengajuan masuk.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>