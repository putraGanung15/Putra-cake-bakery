<?php 
include 'header.php';
?>


<div class="container" style="margin-top: 50px; margin-bottom: 100px;">
  <h2 class="section-title"><b>Manual Aplikasi</b></h2>

  <div class="manual-wrapper">
    <div class="accordion" id="manualAccordion">

      <div class="accordion-item">
        <h4 class="accordion-header" id="headingOne">
          <button class="accordion-button" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            <i class="glyphicon glyphicon-question-sign"></i>&nbsp; Bagaimana Cara Berbelanja di Toko Roti Putra?
          </button>
        </h4>
        <div id="collapseOne" class="accordion-collapse collapse in" aria-labelledby="headingOne" data-parent="#manualAccordion">
          <div class="accordion-body">
            <ol>
              <li>Pastikan Anda sudah <b>Daftar / Register</b> terlebih dahulu.</li>
              <li>Pilih produk yang ingin dibeli dari halaman <b>Produk</b>.</li>
              <li>Lakukan <b>Checkout</b> untuk menyelesaikan pesanan Anda.</li>
            </ol>
          </div>
        </div>
      </div>

    
      <div class="accordion-item">
        <h4 class="accordion-header" id="headingTwo">
          <button class="accordion-button collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            <i class="glyphicon glyphicon-lock"></i>&nbsp; Apakah Data Saya Aman?
          </button>
        </h4>
        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-parent="#manualAccordion">
          <div class="accordion-body">
            <p>Ya, semua data pelanggan disimpan dengan aman di sistem kami dan tidak dibagikan kepada pihak ketiga. Kami juga menggunakan koneksi terenkripsi untuk menjaga keamanan transaksi Anda.</p>
          </div>
        </div>
      </div>


      <div class="accordion-item">
        <h4 class="accordion-header" id="headingThree">
          <button class="accordion-button collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            <i class="glyphicon glyphicon-credit-card"></i>&nbsp; Metode Pembayaran Apa Saja yang Tersedia?
          </button>
        </h4>
        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-parent="#manualAccordion">
          <div class="accordion-body">
            <p>Kami mendukung beberapa metode pembayaran populer seperti:</p>
            <ul>
              <li><b>BCA</b> Transfer Bank</li>
              <li><b>DANA</b> dan <b>OVO</b></li>
              <li><b>GoPay</b></li>
            </ul>
            <p>Pilih metode yang paling nyaman untuk Anda saat checkout.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<style>
.section-title {
  border-bottom: 4px solid #ff8680;
  padding-bottom: 10px;
  margin-bottom: 40px;
  text-align: center;
  color: #333;
}

.manual-wrapper {
  background: #fff;
  border-radius: 12px;
  padding: 20px 30px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.accordion-item {
  border: none;
  margin-bottom: 15px;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.accordion-button {
  width: 100%;
  text-align: left;
  background-color: #fff;
  color: #333;
  padding: 15px 20px;
  border: none;
  font-size: 16px;
  font-weight: 600;
  transition: all 0.3s ease;
}

.accordion-button:hover {
  background-color: #ffeaea;
  color: #ff8680;
}

.accordion-button:not(.collapsed) {
  background-color: #ff8680;
  color: #fff;
  box-shadow: inset 0 -2px 5px rgba(0,0,0,0.1);
}

.accordion-body {
  padding: 20px;
  background-color: #fffafc;
  font-size: 15px;
  color: #444;
}

.accordion-collapse {
  transition: all 0.4s ease;
}

ol li, ul li {
  margin-bottom: 6px;
}
</style>
  

<div class="container" style="margin-top: 50px; margin-bottom: 100px;">
  <h2 class="section-title"><b>How to Order Delivery</b></h2>

  <div class="manual-wrapper">
    <div class="accordion" id="orderAccordion">

      
      <div class="accordion-item">
        <h4 class="accordion-header" id="headingPickUp">
          <button class="accordion-button" type="button" data-toggle="collapse" data-target="#collapsePickUp" aria-expanded="true" aria-controls="collapsePickUp">
            <i class="bi bi-bag-check-fill"></i>&nbsp; Pick-Up Order
          </button>
        </h4>
        <div id="collapsePickUp" class="accordion-collapse collapse in" aria-labelledby="headingPickUp" data-parent="#orderAccordion">
          <div class="accordion-body">
            <p>Anda dapat memesan produk secara online dan mengambil langsung di toko kami.</p>
            <ol>
              <li>Pilih produk yang ingin dipesan.</li>
              <li>Lakukan konfirmasi pesanan Melalui Whatsapp.</li>
              <li>Ambil di toko sesuai waktu yang ditentukan.</li>
            </ol>
          </div>
        </div>
      </div>

      
      <div class="accordion-item">
        <h4 class="accordion-header" id="headingGoFood">
          <button class="accordion-button collapsed" type="button" data-toggle="collapse" data-target="#collapseGoFood" aria-expanded="false" aria-controls="collapseGoFood">
            <i class="bi bi-bicycle"></i>&nbsp; GoFood
          </button>
        </h4>
        <div id="collapseGoFood" class="accordion-collapse collapse" aria-labelledby="headingGoFood" data-parent="#orderAccordion">
          <div class="accordion-body">
            <p>Pesan melalui <b>GoFood</b> untuk pengantaran cepat via Gojek.</p>
            <a href="https://gofood.co.id" target="_blank" class="order-link gofood">Pesan di GoFood</a>
          </div>
        </div>
      </div>

      
      <div class="accordion-item">
        <h4 class="accordion-header" id="headingGrabFood">
          <button class="accordion-button collapsed" type="button" data-toggle="collapse" data-target="#collapseGrabFood" aria-expanded="false" aria-controls="collapseGrabFood">
            <i class="bi bi-scooter"></i>&nbsp; GrabFood
          </button>
        </h4>
        <div id="collapseGrabFood" class="accordion-collapse collapse" aria-labelledby="headingGrabFood" data-parent="#orderAccordion">
          <div class="accordion-body">
            <p>Pesan langsung dari aplikasi <b>GrabFood</b> dan nikmati promo menarik!</p>
            <a href="https://food.grab.com" target="_blank" class="order-link grabfood">Pesan di GrabFood</a>
          </div>
        </div>
      </div>

    
      <div class="accordion-item">
        <h4 class="accordion-header" id="headingShopeeFood">
          <button class="accordion-button collapsed" type="button" data-toggle="collapse" data-target="#collapseShopeeFood" aria-expanded="false" aria-controls="collapseShopeeFood">
            <i class="bi bi-basket-fill"></i>&nbsp; ShopeeFood
          </button>
        </h4>
        <div id="collapseShopeeFood" class="accordion-collapse collapse" aria-labelledby="headingShopeeFood" data-parent="#orderAccordion">
          <div class="accordion-body">
            <p>Gunakan <b>ShopeeFood</b> untuk pemesanan cepat dan mudah dengan ShopeePay.</p>
            <a href="https://shopee.co.id/m/shopeefood" target="_blank" class="order-link shopeefood">Pesan di ShopeeFood</a>
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h4 class="accordion-header" id="headingLuarKota">
          <button class="accordion-button collapsed" type="button" data-toggle="collapse" data-target="#collapseLuarKota" aria-expanded="false" aria-controls="collapseLuarKota">
            <i class="bi bi-truck"></i>&nbsp; Pengiriman Luar Kota
          </button>
        </h4>
        <div id="collapseLuarKota" class="accordion-collapse collapse" aria-labelledby="headingLuarKota" data-parent="#orderAccordion">
          <div class="accordion-body">
            <p>Kami juga menerima pengiriman luar kota melalui ekspedisi seperti JNE, J&T, dan SiCepat. Silakan hubungi admin untuk detail pengiriman.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
.section-title {
  border-bottom: 4px solid #ff8680;
  padding-bottom: 10px;
  margin-bottom: 40px;
  text-align: center;
  color: #333;
}

.manual-wrapper {
  background: #fff;
  border-radius: 12px;
  padding: 20px 30px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.accordion-item {
  border: none;
  margin-bottom: 15px;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.accordion-button {
  width: 100%;
  text-align: left;
  background-color: #fff;
  color: #333;
  padding: 15px 20px;
  border: none;
  font-size: 16px;
  font-weight: 600;
  transition: all 0.3s ease;
}

.accordion-button:hover {
  background-color: #ffeaea;
  color: #ff8680;
}

.accordion-button:not(.collapsed) {
  background-color: #ff8680;
  color: #fff;
  box-shadow: inset 0 -2px 5px rgba(0,0,0,0.1);
}

.accordion-body {
  padding: 20px;
  background-color: #fffafc;
  font-size: 15px;
  color: #444;
}

.accordion-collapse {
  transition: all 0.4s ease;
}

.order-link {
  display: inline-block;
  margin-top: 10px;
  padding: 10px 18px;
  border-radius: 30px;
  color: #fff;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
}

.gofood {
  background-color: #ff0000;
}
.grabfood {
  background-color: #008000;
}
.shopeefood {
  background-color: #ff4500;
}

.order-link:hover {
  transform: translateY(-3px);
  opacity: 0.9;
}
</style>





<?php 
include 'footer.php';
?>
