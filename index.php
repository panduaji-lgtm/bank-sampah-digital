<?php
include 'koneksi.php';

$pesan = "";
if (isset($_POST['submit'])) {
    $nama      = $_POST['nama_warga'];
    $no_hp     = $_POST['no_hp'];
    $alamat    = $_POST['alamat'];
    $jenis     = $_POST['jenis_sampah'];
    $berat     = $_POST['estimasi_berat'];
    $catatan   = $_POST['catatan'];

    $query = "INSERT INTO pengajuan_sampah (nama_warga, no_hp, alamat, jenis_sampah, estimasi_berat, catatan) 
              VALUES ('$nama', '$no_hp', '$alamat', '$jenis', '$berat', '$catatan')";

    if (mysqli_query($koneksi, $query)) {
        $pesan = "<div class='alert success'>Pengajuan penjemputan berhasil dikirim! Petugas akan segera menghubungi Anda.</div>";
    } else {
        $pesan = "<div class='alert danger'>Gagal mengirim pengajuan: " . mysqli_error($koneksi) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Sampah Digital Desa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>🌱 Form Pengajuan Penjemputan Sampah</h2>
        <p>Isi form di bawah ini untuk melaporkan sampah terpilah atau barang layak pakai yang siap dijemput.</p>

        <?php echo $pesan; ?>

        <form action="index.php" method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_warga" required placeholder="Contoh: Budi Santoso">
            </div>

            <div class="form-group">
                <label>Nomor WhatsApp / HP</label>
                <input type="text" name="no_hp" required placeholder="Contoh: 08123456789">
            </div>

            <div class="form-group">
                <label>Alamat Penjemputan</label>
                <textarea name="alamat" rows="3" required placeholder="Nama jalan, RT/RW, nomor rumah"></textarea>
            </div>

            <div class="form-group">
                <label>Kategori Sampah / Barang</label>
                <select name="jenis_sampah" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Plastik & Botol">Plastik & Botol</option>
                    <option value="Kertas & Karton">Kertas & Karton</option>
                    <option value="Elektronik Bekas">Elektronik Bekas</option>
                    <option value="Pakaian Layak Pakai">Pakaian Layak Pakai</option>
                    <option value="Minyak Jelantah">Minyak Jelantah</option>
                </select>
            </div>

            <div class="form-group">
                <label>Estimasi Berat (Kg)</label>
                <input type="number" step="0.1" name="estimasi_berat" required placeholder="Contoh: 2.5">
            </div>

            <div class="form-group">
                <label>Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Misal: Barang dibungkus kardus cokelat"></textarea>
            </div>

            <button type="submit" name="submit" class="btn">Kirim Pengajuan</button>
        </form>
    </div>

</body>
</html>