<?php 
include 'header.php';

if(isset($_POST['submit1'])){
    $id_keranjang = $_POST['id'];
    $qty = $_POST['qty'];

    $edit = mysqli_query($conn, "UPDATE keranjang SET qty = '$qty' WHERE id_keranjang = '$id_keranjang'");
    if($edit){
        echo "<script>
                alert('Keranjang berhasil diperbarui!');
                window.location = 'keranjang.php';
              </script>";
    }
} else if(isset($_GET['del'])){
    $id_keranjang = $_GET['id'];
    $del = mysqli_query($conn, "DELETE FROM keranjang WHERE id_keranjang = '$id_keranjang'");
    if($del){
        echo "<script>
                alert('Produk dihapus dari keranjang.');
                window.location = 'keranjang.php';
              </script>";
    }
}
?>

<style>
    body {
        background-color: #fff5f5;
    }
    .cart-container {
        margin-top: 50px;
        margin-bottom: 120px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        padding: 30px;
    }
    .cart-header {
        border-bottom: 4px solid #ff8680;
        margin-bottom: 30px;
        text-align: center;
    }
    .cart-header h2 {
        font-weight: 700;
        color: #333;
    }
    .table thead th {
        background-color: #ff8680;
        color: white;
        text-align: center;
        vertical-align: middle;
    }
    .table tbody td {
        vertical-align: middle;
        text-align: center;
    }
    .btn-warning {
        background-color: #ffc107;
        border: none;
    }
    .btn-warning:hover {
        background-color: #ffb300;
    }
    .btn-danger {
        background-color: #ff5c5c;
        border: none;
    }
    .btn-danger:hover {
        background-color: #e14c4c;
    }
    .btn-success {
        background-color: #4caf50;
        border: none;
    }
    .btn-primary {
        background-color: #ff8680;
        border: none;
    }
    .grand-total {
        text-align: right;
        font-size: 18px;
        font-weight: bold;
        color: #333;
        padding-top: 15px;
    }
</style>

<div class="container cart-container">
    <div class="cart-header">
        <h2><b>🛒 Keranjang Belanja</b></h2>
    </div>

    <table class="table table-hover table-bordered">
        <?php 
        if(isset($_SESSION['user'])){
            $kode_cs = $_SESSION['kd_cs'];
            $cek = mysqli_query($conn, "SELECT * FROM keranjang WHERE kode_customer = '$kode_cs'");
            $jml = mysqli_num_rows($cek);

            if($jml > 0){
        ?>  
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php 
            $result = mysqli_query($conn, "SELECT k.id_keranjang as keranjang, k.kode_produk as kd, k.nama_produk as nama, k.qty as jml, p.image as gambar, p.harga as hrg 
                                            FROM keranjang k 
                                            JOIN produk p ON k.kode_produk=p.kode_produk 
                                            WHERE kode_customer = '$kode_cs'");
            $no = 1;
            $hasil = 0;
            while($row = mysqli_fetch_assoc($result)){
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['keranjang']; ?>">
            <tr>
                <td><?= $no; ?></td>
                <td><img src="image/produk/<?= $row['gambar']; ?>" width="80" class="rounded shadow-sm"></td>
                <td><b><?= $row['nama']; ?></b></td>
                <td>Rp <?= number_format($row['hrg']); ?></td>
                <td><input type="number" name="qty" class="form-control text-center" value="<?= $row['jml']; ?>" min="1"></td>
                <td><b>Rp <?= number_format($row['hrg'] * $row['jml']); ?></b></td>
                <td>
                    <button type="submit" name="submit1" class="btn btn-warning btn-sm">Update</button>
                    <a href="keranjang.php?del=1&id=<?= $row['keranjang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus produk ini?');">Hapus</a>
                </td>
            </tr>
        </form>
        <?php 
                $hasil += ($row['hrg'] * $row['jml']);
                $no++;
            }
        ?>
        <tr>
            <td colspan="7" class="grand-total">
                Grand Total = Rp <?= number_format($hasil); ?>
            </td>
        </tr>
        <tr>
            <td colspan="7" class="text-right">
                <a href="index.php" class="btn btn-success">← Lanjutkan Belanja</a>
                <a href="checkout.php?kode_cs=<?= $kode_cs; ?>" class="btn btn-primary">Checkout →</a>
            </td>
        </tr>
        <?php 
            } else {
                echo "<tr><td colspan='7' class='text-center bg-warning'><h5><b>Keranjang Belanja Anda Kosong</b></h5></td></tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='text-center bg-danger text-white'><h5><b>Silakan login terlebih dahulu untuk berbelanja</b></h5></td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
