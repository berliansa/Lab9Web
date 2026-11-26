<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $harga_jual = $_POST['harga_jual'] ?? '';
    $harga_beli = $_POST['harga_beli'] ?? '';
    $stok = $_POST['stok'] ?? '';

    if (
        $nama === '' ||
        !in_array($kategori, ['Komputer', 'Elektronik', 'Hand Phone'], true) ||
        !is_numeric($harga_jual) ||
        !is_numeric($harga_beli) ||
        !ctype_digit((string)$stok)
    ) {
        die("Data tidak valid. Silakan periksa kembali.");
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO data_barang
        (nama, kategori, harga_jual, harga_beli, stok, gambar)
        VALUES (?, ?, ?, ?, ?, NULL)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok
    );

    if (mysqli_stmt_execute($stmt)) {
        setFlash('success', 'Data barang berhasil ditambahkan.');
        } else {
            setFlash('error', 'Data barang gagal ditambahkan.');
}

header("Location: index.php?page=user/list");
exit;
}
?>

<section>
    <h2>Tambah Barang</h2>

    <form method="post" action="index.php?page=user/add">

        <p>
            <label>Nama Barang</label><br>
            <input type="text" name="nama" required>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori" required>
                <option value="Komputer">Komputer</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Hand Phone">Hand Phone</option>
            </select>
        </p>

        <p>
            <label>Harga Jual</label><br>
            <input type="number" name="harga_jual" min="0" required>
        </p>

        <p>
            <label>Harga Beli</label><br>
            <input type="number" name="harga_beli" min="0" required>
        </p>

        <p>
            <label>Stok</label><br>
            <input type="number" name="stok" min="0" required>
        </p>

        <button type="submit">Simpan</button>

    </form>
</section>