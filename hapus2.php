<?php
require 'function.php';


// pastikan id ada
if (!isset($_GET['id'])) {
    header("Location: kategori.php");
    exit;
}

$id = $_GET['id'];

if (hapus_kategori($id) > 0) {
    echo "<script>
            alert('Kategori berhasil dihapus!');
            document.location.href = 'kategori.php';
          </script>";
} else {
    echo "<script>
            alert('Kategori gagal dihapus!');
            document.location.href = 'kategori.php';
          </script>";
}
?>
