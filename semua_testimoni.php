<?php 
include 'header.php'; 
include 'koneksi/koneksi.php';
?>

<div class="testimoni-container py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold title">Semua Testimoni</h2>
      <div class="underline mx-auto"></div>
      <p class="text-muted mt-2">Apa kata pelanggan tentang roti kami 🍞</p>
    </div>

    <div class="row justify-content-center">
      <?php
      $query = "SELECT * FROM kritik_saran ORDER BY tanggal DESC";
      $result = mysqli_query($conn, $query);

      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "
          <div class='col-md-4 col-sm-6 mb-4 fade-in'>
            <div class='card testimonial-card shadow-sm border-0'>
              <div class='card-body'>
                <h5 class='name'>".$row['nama']."</h5>
                <small class='date'>".date('d M Y H:i', strtotime($row['tanggal']))."</small>
                <p class='message mt-3'>".$row['pesan']."</p>
              </div>
            </div>
          </div>";
        }
      } else {
        echo "<p class='text-center'>Belum ada testimoni.</p>";
      }
      ?>
    </div>

    <div class="text-center mt-4">
      <a href='kritik_saran.php' class='btn back-btn'>Kembali</a>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<style>
.testimoni-container {
  background-color: #fff5f6;
  min-height: 100vh;
}

.title {
  color: #ff8680;
  font-weight: 700;
}
.underline {
  width: 100px;
  height: 4px;
  background-color: #ff8680;
  border-radius: 5px;
}

.testimonial-card {
  background-color: #fff;
  border-radius: 15px;
  padding: 20px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.testimonial-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 18px rgba(255, 134, 128, 0.35);
}

.testimonial-card .name {
  color: #ff8680;
  font-weight: 600;
  font-size: 18px;
}
.testimonial-card .date {
  color: #999;
  font-size: 13px;
}
.testimonial-card .message {
  color: #333;
  font-size: 15px;
  line-height: 1.6;
}

.back-btn {
  background-color: #ff8680;
  color: #fff;
  border-radius: 25px;
  padding: 10px 25px;
  font-weight: 500;
  transition: background-color 0.3s ease, transform 0.2s ease;
}
.back-btn:hover {
  background-color: #e25f58;
  transform: scale(1.05);
  color: #fff;
}

.fade-in {
  opacity: 0;
  transform: translateY(20px);
  animation: fadeInUp 0.7s ease forwards;
}
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 768px) {
  .testimonial-card {
    margin-bottom: 20px;
  }
}
</style>
