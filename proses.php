<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjam Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Data Peminjam Buku</h2>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $judul = $_POST['judul'];
            $tgl_pinjam = $_POST['tgl_pinjam'];
            $tgl_kembali = $_POST['tgl_kembali'];

            echo "<p><strong>Nama:</strong> $nama</p>";
            echo "<p><strong>Kelas:</strong> $kelas</p>";
            echo "<p><strong>Judul Buku:</strong> $judul</p>";
            echo "<p><strong>Tanggal Pinjam:</strong> $tgl_pinjam</p>";
            echo "<p><strong>Tanggal Kembali:</strong> $tgl_kembali</p>";
        } else {
            echo "<p>Data tidak ditemukan. Silakan isi form terlebih dahulu.</p>";
        }
        ?>

        <a href="index.html"><button>Kembali ke Form</button></a>
    </div>
</body>
</html>