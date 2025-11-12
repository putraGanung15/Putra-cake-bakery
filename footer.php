<footer class="footer-modern">
  <div class="container py-4">
    <div class="row">
      
      <!-- Kolom 1: Info Toko -->
      <div class="col-md-4 mb-3">
        <h4 class="footer-title">Toko Roti Putra</h4>
        <p>Jl. Tanah Merah Indah 1 No.10C</p>
        <p><i class="bi bi-telephone-fill"></i> +62 878 8642 7720</p>
        <p><i class="bi bi-envelope-fill"></i> putraxd15@gmail.com</p>
      </div>

      <!-- Kolom 2: Menu -->
      <div class="col-md-4 mb-3">
        <h5 class="footer-subtitle">Menu</h5>
        <ul class="footer-links">
          <li><a href="produk.php">Produk</a></li>
          <li><a href="about.php">Tentang Kami</a></li>
          <li><a href="manual.php">Manual Aplikasi</a></li>
          <li><a href="kritik&saran.php">Kritik dan Saran</a></li>
        </ul>
      </div>

      <div class="col-md-4 mb-3">
        <h5 class="footer-subtitle">Ikuti Kami</h5>
        <div class="social-icons mb-3">
          <a href="https://www.facebook.com/putrabakery" target="_blank"><i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/putrabakery" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="https://twitter.com/putrabakery" target="_blank"><i class="bi bi-twitter-x"></i></a>
          <a href="https://wa.me/6287886427720" target="_blank"><i class="bi bi-whatsapp"></i></a>
        </div>

        <h5 class="footer-subtitle">Delivery Online</h5>
        <div class="delivery-icons">
          <a href="https://gofood.co.id" target="_blank"><img src="image/footer/gofood.jpeg" alt="GoFood"></a>
          <a href="https://food.grab.com" target="_blank"><img src="image/footer/grabfood.jpeg" alt="GrabFood"></a>
          <a href="https://shopee.co.id/m/shopeefood" target="_blank"><img src="image/footer/shoopefood.jpeg" alt="ShopeeFood"></a>
        </div>
      </div>

    </div>
  </div>

  <div class="copy">
    <span>&copy; <?= date('Y'); ?> PutraXD15 — All Rights Reserved.</span>
  </div>
</footer>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

.footer-modern {
  border-top: 4px solid #ff8680;
  background-color: #fff;
  color: #333;
  font-family: "Poppins", sans-serif;
}

.footer-title {
  color: #ff8680;
  font-weight: 700;
  margin-bottom: 10px;
}

.footer-subtitle {
  font-weight: 600;
  margin-bottom: 10px;
  color: #ff8680;
}

.footer-links {
  list-style: none;
  padding: 0;
}

.footer-links li {
  margin-bottom: 6px;
}

.footer-links a {
  color: #000;
  text-decoration: none;
  transition: color 0.3s ease;
}

.footer-links a:hover {
  color: #ff8680;
}

.social-icons a {
  color: #ff8680;
  margin-right: 10px;
  font-size: 22px;
  transition: transform 0.3s ease, color 0.3s ease;
}

.social-icons a:hover {
  color: #e24f49;
  transform: scale(1.2);
}

.delivery-icons {
  display: flex;
  align-items: center;
  gap: 12px;
}

.delivery-icons img {
  width: 45px;
  height: auto;
  border-radius: 8px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.delivery-icons img:hover {
  transform: scale(1.15);
  box-shadow: 0 3px 10px rgba(255,134,128,0.4);
}

.copy {
  background-color: #ff8680;
  color: #fff;
  text-align: center;
  font-size: 14px;
  padding: 10px 0;
  margin-top: 20px;
}

@media (max-width: 768px) {
  .footer-modern .row {
    text-align: center;
  }
  .social-icons, .delivery-icons {
    justify-content: center;
  }
}
</style>
