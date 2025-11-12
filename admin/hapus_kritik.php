<?php
include '../koneksi/koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM kritik_saran WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Pesan berhasil dihapus!');
                window.location='admin_kritik.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus pesan: " . mysqli_error($conn) . "');
                window.location='admin_kritik.php';
              </script>";
    }
} else {
    echo "<script>
            alert('ID tidak ditemukan!');
            window.location='admin_kritik.php';
          </script>";
}
?>
