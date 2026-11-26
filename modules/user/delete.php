<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?page=user/list");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID barang tidak valid.");
}

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM data_barang WHERE id_barang=?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: index.php?page=user/list");
exit;

?>