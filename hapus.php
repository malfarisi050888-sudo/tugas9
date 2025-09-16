<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id_pasien='$id'");
$data = mysqli_fetch_array($query);

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];

    $query_update = "UPDATE pasien SET judul='$judul', stok='$stok', kategori='$kategori' WHERE id_pasien='$id'";
    mysqli_query($koneksi, $query_update);

    header("location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Pasien</title>
</head>
<body>
    <h2>Ubah Data Pasien</h2>
    <form method="POST" action="">
        <label>Judul:</label><br>
        <input type="text" name="judul" value="<?php echo $data['judul']; ?>" required><br><br>
        
        <label>Stok:</label><br>
        <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required><br><br>
        
        <label>Kategori:</label><br>
        <input type="text" name="kategori" value="<?php echo $data['kategori']; ?>" required><br><br>
        
        <button type="submit" name="submit">Simpan Perubahan</button>
    </form>
</body>
</html>