<?php
$sql = "SELECT * FROM data_barang ORDER BY id_barang DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<section>
    <h2>Data Barang</h2>

    <p>
        <a href="index.php?page=user/add">+ Tambah Barang</a>
    </p>

    <table border="1" cellpadding="10">
        <tr>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= e($row['nama']); ?></td>
                    <td><?= e($row['kategori']); ?></td>
                    <td>Rp <?= number_format((float)$row['harga_jual'], 0, ',', '.'); ?></td>
                    <td>Rp <?= number_format((float)$row['harga_beli'], 0, ',', '.'); ?></td>
                    <td><?= e($row['stok']); ?></td>
                    <td>
                        <a href="index.php?page=user/edit&id=<?= (int)$row['id_barang']; ?>">
                            Ubah
                        </a>

                        |

                        <form method="post"
                              action="index.php?page=user/delete"
                              style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$row['id_barang']; ?>">

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">Belum ada data.</td>
            </tr>
        <?php endif; ?>
    </table>
</section>