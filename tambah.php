<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];

    $query = "INSERT INTO pasien (judul, stok, kategori) VALUES ('$judul', '$stok', '$kategori')";
    mysqli_query($koneksi, $query);
    
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pasien</title>
</head>
<body>
    <h2>Tambah Pasien Baru</h2>
    <form method="POST" action="">
        <label>Judul:</label><br>
        <input type="text" name="judul" required><br><br>
        
        <label>Stok:</label><br>
        <input type="number" name="stok" required><br><br>
        
        <label>Kategori:</label><br>
        <input type="text" name="kategori" required><br><br>
        
        <button type="submit" name="submit">Simpan</button>
    </form>
</body>
</html>