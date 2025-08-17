<?php
require '../../includes/config.php';
if (isset($_POST['id'])) {
    $seller_id = $_POST['id'];

    // Panggil fungsi approve dengan ID seller
    approve($seller_id);
} else {
    echo "ID seller tidak ditemukan.";
}

function approve($id) {
    global $conn;

    // Update status seller menjadi aktif
    $query = "UPDATE tb_penjual SET is_active = 1 WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}