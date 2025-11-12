<?php 
include 'header.php';
?>



<div class="hero-section" style="position: relative; height: 650px; overflow: hidden;">
  <img src="image/home/2.png" alt="Putra Bakery" 
       style="width:100%; height:100%; object-fit:cover; filter:brightness(60%);">

  <div class="hero-text">
    <h4>Selamat Datang di 
      <span class="brand-name">Putra Bakery</span>
    </h4>

    <h1>Best Quality Bakery</h1>

    <p>Spesialis Hantaran & Kue Pilihan</p>

    <a href="produk.php" class="hero-btn">🍰 Lihat Produk</a>
  </div>
</div>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Poppins:wght@400;600;800&display=swap');

  .hero-section {
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    color: white;
    text-align: center;
  }

  .hero-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation: fadeIn 2s ease-out forwards;
  }

  .hero-text h4 {
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    font-size: 22px;
    margin-bottom: 10px;
    opacity: 0;
    animation: fadeSlideDown 1.5s ease forwards;
  }

  .hero-text .brand-name {
    color: #ffb6b0;
    font-weight: 800;
    display: inline-block;
    transition: all 0.4s ease;
    animation: popUp 2.2s ease forwards;
    cursor: pointer;
  }

  .hero-text .brand-name:hover {
    color: #fff;
    text-shadow: 0 0 15px #ff8a80;
    transform: scale(1.08);
  }

  .hero-text h1 {
    font-family: 'Playfair Display', serif;
    font-size: 64px;
    font-weight: 800;
    margin: 10px 0;
    opacity: 0;
    animation: fadeSlideUp 2s ease 0.5s forwards;
  }

  .hero-text p {
    font-family: 'Poppins', sans-serif;
    font-size: 18px;
    font-style: italic;
    opacity: 0;
    animation: fadeSlideUp 2.5s ease 0.8s forwards;
  }

  .hero-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 30px;
    background-color: #ff8680;
    color: white;
    border-radius: 30px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.3s ease;
    opacity: 0;
    animation: fadeSlideUp 3s ease 1s forwards;
  }

  .hero-btn:hover {
    background-color: #ffb6b0;
    color: #fff;
    box-shadow: 0 0 15px rgba(255, 134, 128, 0.6);
    transform: translateY(-3px);
  }

  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  @keyframes fadeSlideDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeSlideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes popUp {
    0% { opacity: 0; transform: scale(0.8); }
    60% { opacity: 1; transform: scale(1.08); }
    100% { transform: scale(1); }
  }
</style>


<div class="container">
	<h4 class="text-center" style="font-family: arial; padding-top: 10px; padding-bottom: 10px; font-style: italic; line-height: 29px; border-top: 2px solid #ff8d87; border-bottom: 2px solid #ff8d87;">
		Toko Roti Putra adalah toko roti lokal yang berdiri dengan semangat untuk menghadirkan roti segar, lezat, dan berkualitas setiap hari. Kami percaya bahwa setiap potongan roti bukan hanya makanan, tetapi juga bentuk cinta dan kebahagiaan yang bisa dibagikan.
	</h4>

	<h2 style="width: 100%; border-bottom: 4px solid #ff8680; margin-top: 80px;"><b>Produk Kami</b></h2>

	<div class="row">
		<?php 
		$result = mysqli_query($conn, "SELECT * FROM produk");
		while ($row = mysqli_fetch_assoc($result)) {
		?>
			<div class="col-sm-6 col-md-4">
				<div class="thumbnail">
					<img src="image/produk/<?= $row['image']; ?>">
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
		<?php } ?>
	</div>
</div>


<div class="container" style="margin-top:80px; margin-bottom:80px;">
  <h2 class="text-center" style="font-weight:bold; margin-bottom:60px; border-bottom:4px solid #ff8680; display:inline-block; padding-bottom:5px;">
    Keunggulan Kami
  </h2>

  <div class="row text-center" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px;">

    <div class="col-sm-6 col-md-4" style="max-width: 340px;">
      <div class="panel panel-default" style="border:none; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:15px; padding:30px; height:100%; transition: transform 0.3s, box-shadow 0.3s;">
        <span class="glyphicon glyphicon-grain" style="font-size:45px; color:#3B5BDB; margin-bottom:15px;"></span>
        <h4><b>Banyak Varian</b></h4>
        <p>Toko kami mempunyai lebih dari 500 varian produk, mulai dari roti mini dan jajan pasar hingga spiku dan brownies.</p>
      </div>
    </div>

    <div class="col-sm-6 col-md-4" style="max-width: 340px;">
      <div class="panel panel-default" style="border:none; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:15px; padding:30px; height:100%; transition: transform 0.3s, box-shadow 0.3s;">
        <span class="glyphicon glyphicon-heart" style="font-size:45px; color:#3B5BDB; margin-bottom:15px;"></span>
        <h4><b>Bahan Terbaik & Tanpa Pengawet</b></h4>
        <p>Semua produk kami menggunakan bahan berkualitas tinggi dan bebas dari bahan pengawet berbahaya.</p>
      </div>
    </div>

    <div class="col-sm-6 col-md-4" style="max-width: 340px;">
      <div class="panel panel-default" style="border:none; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:15px; padding:30px; height:100%; transition: transform 0.3s, box-shadow 0.3s;">
        <span class="glyphicon glyphicon-usd" style="font-size:45px; color:#3B5BDB; margin-bottom:15px;"></span>
        <h4><b>Harga Bersaing</b></h4>
        <p>Semua produk kami memiliki harga yang terjangkau dan bersaing di pasaran.</p>
      </div>
    </div>

    <div class="col-sm-6 col-md-4" style="max-width: 340px;">
      <div class="panel panel-default" style="border:none; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:15px; padding:30px; height:100%; transition: transform 0.3s, box-shadow 0.3s;">
        <span class="glyphicon glyphicon-certificate" style="font-size:45px; color:#3B5BDB; margin-bottom:15px;"></span>
        <h4><b>Meraih Penghargaan</b></h4>
        <p>Toko kami telah memenangkan berbagai penghargaan bergengsi seperti MURI dan Jawa Pos Culinary Awards.</p>
      </div>
    </div>

    <div class="col-sm-6 col-md-4" style="max-width: 340px;">
      <div class="panel panel-default" style="border:none; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:15px; padding:30px; height:100%; transition: transform 0.3s, box-shadow 0.3s;">
        <span class="glyphicon glyphicon-book" style="font-size:45px; color:#3B5BDB; margin-bottom:15px;"></span>
        <h4><b>Resep Kuno</b></h4>
        <p>Semua roti dan kue kami dibuat menggunakan resep tradisional sejak tahun 1989.</p>
      </div>
    </div>

    <div class="col-sm-6 col-md-4" style="max-width: 340px;">
      <div class="panel panel-default" style="border:none; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:15px; padding:30px; height:100%; transition: transform 0.3s, box-shadow 0.3s;">
        <span class="glyphicon glyphicon-gift" style="font-size:45px; color:#3B5BDB; margin-bottom:15px;"></span>
        <h4><b>Pesanan Khusus</b></h4>
        <p>Kami melayani pesanan khusus untuk acara keluarga, ulang tahun, kantor, dan berbagai event lainnya.</p>
      </div>
    </div>

  </div>
</div>

<style>
  .panel:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  }
</style>
<br><br><br><br>

<?php 
include 'footer.php';
?>
