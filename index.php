<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="container mx-auto p-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Daftar Pasien</h2>
        
        <div class="mb-4">
            <a href="tambah.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-300">
                Tambah Pasien
            </a>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">No</th>
                        <th class="py-3 px-6 text-left">ID Pasien</th>
                        <th class="py-3 px-6 text-left">Judul</th>
                        <th class="py-3 px-6 text-left">Stok</th>
                        <th class="py-3 px-6 text-left">Kategori</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    <?php
                    include 'koneksi.php';
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT * FROM pasien");
                    while ($data = mysqli_fetch_array($query)) {
                    ?>
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 whitespace-nowrap"><?php echo $no++; ?></td>
                        <td class="py-3 px-6"><?php echo $data['id_pasien']; ?></td>
                        <td class="py-3 px-6"><?php echo $data['judul']; ?></td>
                        <td class="py-3 px-6"><?php echo $data['stok']; ?></td>
                        <td class="py-3 px-6"><?php echo $data['kategori']; ?></td>
                        <td class="py-3 px-6 text-center">
                            <a href="ubah.php?id=<?php echo $data['id_pasien']; ?>" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded text-xs transition duration-300">Ubah</a>
                            <a href="hapus.php?id=<?php echo $data['id_pasien']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-xs ml-2 transition duration-300">Hapus</a>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>