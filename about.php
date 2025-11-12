<?php 
include 'header.php';
?>


<div style="
  position: relative;
  background-image: url('images/roti.png');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  padding: 120px 0;
  color: #333;
">

  <div style="
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    backdrop-filter: blur(8px);
    background-color: rgba(255, 255, 255, 0.6);
    z-index: 0;
  "></div>

  <div class="container text-center" style="position: relative; z-index: 1;">
    <h1 style="font-weight: bold; font-size: 48px; color: #ff8680;">Tentang Kami</h1>
    <p style="font-size: 18px; color: #444; max-width: 750px; margin: 20px auto; line-height: 1.8;">
      Menghadirkan kehangatan dalam setiap gigitan roti sejak pertama kali dibuka.  
      Toko Roti Putra hadir untuk membawa senyum di setiap meja makan Anda.
    </p>
  </div>
</div>


<div class="container" style="padding: 80px 0;">
  <div class="row align-items-center">
    <div class="col-md-6" data-aos="fade-right">
      <img src="image/tentang/roti2.png" alt="Roti Putra" style="width:100%; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.1);">
    </div>
    <div class="col-md-6" data-aos="fade-left">
      <h2 style="color:#ff8680; font-weight:bold; margin-bottom:20px;">Cerita Kami</h2>
      <p style="font-size:16px; line-height:1.8; text-align:justify;">
        Toko Roti Putra adalah toko roti lokal yang berdiri dengan semangat menghadirkan roti segar, lezat, dan berkualitas setiap hari. 
        Kami percaya bahwa setiap potongan roti bukan hanya makanan, tetapi juga bentuk cinta dan kebahagiaan yang bisa dibagikan.
        <br><br>
        Didirikan oleh tim yang berpengalaman di dunia bakery, kami menggunakan bahan-bahan pilihan terbaik — 
        mulai dari tepung premium hingga mentega berkualitas. Semua produk dibuat dengan ketelitian tinggi agar menghasilkan rasa yang sempurna.
      </p>
    </div>
  </div>
</div>

<div style="background-color:#fff7f7; padding:80px 0;">
  <div class="container">

    <div class="row" style="margin-bottom:60px;">
      <div class="col-md-6" data-aos="fade-up">
        <h2 style="
          border-left:6px solid #ff8680;
          padding-left:15px;
          font-weight:bold;
          margin-bottom:15px;
        ">VISI</h2>
        <p style="font-size:16px; line-height:1.8; text-align:justify;">
          Menjadi toko roti terbaik dan terpercaya yang selalu menghadirkan cita rasa roti berkualitas tinggi, sehat, dan lezat 
          untuk seluruh masyarakat Indonesia.
        </p>
      </div>

      <div class="col-md-6" data-aos="fade-up" data-aos-delay="150">
        <h2 style="
          border-left:6px solid #ff8680;
          padding-left:15px;
          font-weight:bold;
          margin-bottom:15px;
        ">MISI</h2>
        <ul style="margin-left:15px; font-size:16px; line-height:1.8; text-align:justify;">
          <li>Mengutamakan kualitas dan kesegaran dalam setiap produk roti.</li>
          <li>Memberikan pelayanan yang ramah, cepat, dan memuaskan.</li>
          <li>Berinovasi dalam varian roti sesuai tren dan selera masyarakat.</li>
          <li>Menjaga kebersihan dan higienitas dalam setiap tahap produksi.</li>
          <li>Mendukung pemberdayaan masyarakat lokal melalui bahan baku dalam negeri.</li>
        </ul>
      </div>
    </div>

  </div>
</div>

<section class="why-choose-us">
  <div class="container text-center">
    <h5 class="subtitle">Mengapa Memilih Kami</h5>
    <h2 class="title">Rasakan Perbedaannya dan Rasa Setiap Gigitanya</h2>

    <div class="row justify-content-center mt-5">
  
      <div class="col-md-4 mb-4">
        <div class="feature-card">
          <i class="bi bi-cart3 feature-icon"></i>
          <h4>Bahan Fresh</h4>
          <p>Bahan-bahan segar untuk rasa autentik setiap hari.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="feature-card">
          <i class="bi bi-shop feature-icon"></i>
          <h4>Pengalaman</h4>
          <p>Outlet yang menarik dan menakjubkan, tempat terbaik untuk menikmati cita rasa roti kami.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="feature-card">
          <i class="bi bi-star feature-icon"></i>
          <h4>Bakery Lezat</h4>
          <p>Kelezatan tiada tara, setiap gigitan memikat lidah Anda.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
  .why-choose-us {
    background-color: #f9f7f7;
    padding: 80px 0;
    font-family: "Poppins", sans-serif;
  }

  .why-choose-us .subtitle {
    color: #a64ca6;
    font-weight: 600;
    font-size: 18px;
    margin-bottom: 10px;
    letter-spacing: 0.5px;
    animation: fadeInDown 1s ease;
  }

  .why-choose-us .title {
    font-family: "Playfair Display", serif;
    font-size: 36px;
    font-weight: 800;
    color: #333;
    animation: fadeInUp 1.2s ease;
  }

  .feature-card {
    background: #fff;
    border-radius: 12px;
    padding: 40px 25px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    transition: all 0.4s ease;
    height: 100%;
  }

  .feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 6px 25px rgba(255, 134, 128, 0.25);
  }

  .feature-icon {
    font-size: 45px;
    color: #a64ca6;
    margin-bottom: 20px;
    transition: all 0.3s ease;
  }

  .feature-card:hover .feature-icon {
    color: #ff8680;
    transform: scale(1.1);
  }

  .feature-card h4 {
    font-weight: 600;
    font-size: 20px;
    color: #333;
    margin-bottom: 10px;
  }

  .feature-card p {
    font-size: 15px;
    color: #666;
    line-height: 1.6;
  }

  @keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 768px) {
    .feature-card {
      margin-bottom: 20px;
    }
  }
</style>




<div class="container text-center" style="padding:80px 0;">
  <h3 style="font-size:24px; color:#444; font-style:italic;">
    “Kami percaya bahwa roti yang baik bukan hanya soal rasa,  
    tapi tentang cinta yang tercampur di setiap adonannya.”
  </h3>
  <p style="margin-top:20px; color:#ff8680; font-weight:bold;">– Tim Toko Roti Putra</p>
</div>


<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
</script>

<?php 
include 'footer.php';
?>
