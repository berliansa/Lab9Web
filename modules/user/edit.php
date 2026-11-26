<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID barang tidak valid.");
}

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
        die("Data tidak valid.");
    }

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE data_barang
         SET nama=?, kategori=?, harga_jual=?,
             harga_beli=?, stok=?
         WHERE id_barang=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $id
    );

    mysqli_stmt_execute($stmt);

    header("Location: index.php?page=user/list");
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM data_barang WHERE id_barang=?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data barang tidak ditemukan.");
}
?>

<section>
    <h2>Ubah Barang</h2>

    <form method="post"
          action="index.php?page=user/edit&id=<?= $id; ?>">

        <p>
            <label>Nama Barang</label><br>
            <input type="text" name="nama"
                   value="<?= e($data['nama']); ?>" required>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori">
                <option value="Komputer"
                    <?= $data['kategori'] === 'Komputer' ? 'selected' : ''; ?>>
                    Komputer
                </option>

                <option value="Elektronik"
                    <?= $data['kategori'] === 'Elektronik' ? 'selected' : ''; ?>>
                    Elektronik
                </option>

                <option value="Hand Phone"
                    <?= $data['kategori'] === 'Hand Phone' ? 'selected' : ''; ?>>
                    Hand Phone
                </option>
            </select>
        </p>

        <p>
            <label>Harga Jual</label><br>
            <input type="number" name="harga_jual"
                   value="<?= e($data['harga_jual']); ?>" min="0" required>
        </p>

        <p>
            <label>Harga Beli</label><br>
            <input type="number" name="harga_beli"
                   value="<?= e($data['harga_beli']); ?>" min="0" required>
        </p>

        <p>
            <label>Stok</label><br>
            <input type="number" name="stok"
                   value="<?= e($data['stok']); ?>" min="0" required>
        </p>

        <button type="submit">Simpan Perubahan</button>
    </form>
</section>