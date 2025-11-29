<?php
require("function.php");

$id = $_GET['id'];

if (hapus_buku($id) > 0) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='buku.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location='buku.php';</script>";
}
