<?php 
include 'header.php';
?>

<div class="container">
    <h2 style="width: 100%; border-bottom: 4px solid #ff8680; margin-bottom: 40px;">
        <b>✨ Best Seller ✨</b>
    </h2>

    <div class="row">
        <?php 
        
        $best_seller = mysqli_query($conn, "SELECT * FROM produk WHERE nama IN ('Kue Ulang Tahun', 'Kue Sus', 'Maryam')");
        if(mysqli_num_rows($best_seller) > 0){
            while ($row = mysqli_fetch_assoc($best_seller)) {
        ?>
            <div class="col-sm-6 col-md-4">
                <div class="thumbnail" style="border: 2px solid #ff8680;">
                    <img src="image/produk/<?= $row['image']; ?>" alt="<?= $row['nama']; ?>">
                    <div class="caption text-center">
                        <h3 style="color:#ff5c58;"><?= $row['nama']; ?></h3>
                        <h4>Rp.<?= number_format($row['harga']); ?></h4>
                        <span class="label label-danger" style="font-size:13px;">Best Seller</span>
                        <div class="row" style="margin-top:10px;">
                            <div class="col-md-6">
                                <a href="detail_produk.php?produk=<?= $row['kode_produk']; ?>" class="btn btn-warning btn-block">Detail</a> 
                            </div>
                            <?php if(isset($_SESSION['kd_cs'])){ ?>
                                <div class="col-md-6">
                                    <a href="proses/add.php?produk=<?= $row['kode_produk']; ?>&kd_cs=<?= $kode_cs; ?>&hal=1" class="btn btn-success btn-block">
                                        <i class="glyphicon glyphicon-shopping-cart"></i> Tambah
                                    </a>
                                </div>
                            <?php } else { ?>
                                <div class="col-md-6">
                                    <a href="keranjang.php" class="btn btn-success btn-block">
                                        <i class="glyphicon glyphicon-shopping-cart"></i> Tambah
                                    </a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
            }
        } else {
            echo "<p class='text-center'>Belum ada produk best seller.</p>";
        }
        ?>
    </div>


    <h2 style="width: 100%; border-bottom: 4px solid #ff8680; margin-top: 70px;">
        <b>Produk Kami</b>
    </h2>

    <div class="row">
        <?php 
        $result = mysqli_query($conn, "SELECT * FROM produk");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-sm-6 col-md-4">
                <div class="thumbnail">
                    <img src="image/produk/<?= $row['image']; ?>" >
                    <div class="caption">
                        <h3><?= $row['nama']; ?></h3>
                        <h4>Rp.<?= number_format($row['harga']); ?></h4>
                        <div class="row">
                            <div class="col-md-6">
                                <a href="detail_produk.php?produk=<?= $row['kode_produk']; ?>" class="btn btn-warning btn-block">Detail</a> 
                            </div>
                            <?php if(isset($_SESSION['kd_cs'])){ ?>
                                <div class="col-md-6">
                                    <a href="proses/add.php?produk=<?= $row['kode_produk']; ?>&kd_cs=<?= $kode_cs; ?>&hal=1" class="btn btn-success btn-block" role="button">
                                        <i class="glyphicon glyphicon-shopping-cart"></i> Tambah
                                    </a>
                                </div>
                            <?php } else { ?>
                                <div class="col-md-6">
                                    <a href="keranjang.php" class="btn btn-success btn-block" role="button">
                                        <i class="glyphicon glyphicon-shopping-cart"></i> Tambah
                                    </a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
        }
        ?>
    </div>
</div>

<style>
.thumbnail {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden; 
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
}

.thumbnail:hover {
    transform: scale(1.05); 
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); 
    z-index: 10;
}

.thumbnail img {
    transition: transform 0.3s ease;
    width: 100%; 
    height: auto;
}

.thumbnail:hover img {
    transform: scale(1.02); 
}
</style>

<?php 
include 'footer.php';
?>
