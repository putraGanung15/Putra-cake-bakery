<?php 
include 'header.php'; 
include 'koneksi/koneksi.php';

if (isset($_POST['kirim'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $pesan = $_POST['pesan'];
  $tanggal = date("Y-m-d H:i:s");

  $query = "INSERT INTO kritik_saran (nama, email, pesan, tanggal)
            VALUES ('$nama', '$email', '$pesan', '$tanggal')";
  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>alert('Terima kasih atas kritik dan sarannya!'); window.location='".$_SERVER['PHP_SELF']."';</script>";
  } else {
    die('Gagal mengirim data! Error MySQL: ' . mysqli_error($conn));
  }
}
?>

<div class="container" style="margin-top:60px; margin-bottom:100px;">
  <h2 class="text-center" style="font-weight:bold; color:#ff8680; border-bottom:4px solid #ff8680; display:inline-block; padding-bottom:8px;">
    Kritik & Saran
  </h2>

  <div class="card shadow-sm mx-auto mt-4" style="max-width:600px; border:none; border-radius:20px;">
    <div class="card-body p-4">
      <form method="post">
        <div class="form-group mb-3">
          <label><strong>Nama:</strong></label>
          <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
        </div>
        <div class="form-group mb-3">
          <label><strong>Email:</strong></label>
          <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda" required>
        </div>
        <div class="form-group mb-4">
          <label><strong>Pesan:</strong></label>
          <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan Anda..." required></textarea>
        </div>
        <button type="submit" name="kirim" class="btn btn-block"
          style="background-color:#ff8680; color:#fff; border-radius:25px; padding:10px; font-weight:600;">
          Kirim Pesan
        </button>
      </form>
    </div>
  </div>

  <div class="testimoni-section" style="margin-top:80px;">
    <h3 class="text-center" style="font-weight:bold; color:#ff8680;">Testimoni Terbaru</h3>
    <hr style="border-top:2px solid #ff8680; width:120px; margin:auto; margin-bottom:40px;">

    <div class="row justify-content-center">
      <?php
      $query = "SELECT * FROM kritik_saran ORDER BY tanggal DESC LIMIT 3";
      $result = mysqli_query($conn, $query);

      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "
          <div class='col-md-4 mb-4'>
            <div class='card testimoni-card h-100'>
              <div class='card-body'>
                <div class='d-flex align-items-center mb-3'>
                  <div class='icon' style=\"background-color:#ff8680; color:#fff; border-radius:50%; width:45px; height:45px; display:flex; align-items:center; justify-content:center; font-weight:bold;\">
                    ".strtoupper(substr($row['nama'], 0, 1))."
                  </div>
                  <div class='ms-3'>
                    <h5 style='color:#ff8680; margin:0;'>".$row['nama']."</h5>
                    <small class='text-muted'>".date('d M Y H:i', strtotime($row['tanggal']))."</small>
                  </div>
                </div>
                <p style='color:#444;'>".$row['pesan']."</p>
              </div>
            </div>
          </div>";
        }
      } else {
        echo "<p class='text-center'>Belum ada testimoni.</p>";
      }
      ?>
    </div>

    <div class="text-center mt-3">
      <a href="semua_testimoni.php" class="btn" 
         style="background-color:#ff8680; color:#fff; border-radius:25px; padding:10px 25px; font-weight:600;">
         Lihat Semua Testimoni
      </a>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<style>
.testimoni-card {
  border: none;
  border-radius: 15px;
  background-color: #fff5f5;
  transition: all 0.3s ease;
  box-shadow: 0 3px 8px rgba(255, 134, 128, 0.2);
}
.testimoni-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 18px rgba(255, 134, 128, 0.4);
}
label {
  color: #555;
}
.form-control {
  border-radius: 12px;
  border: 1px solid #ffb3b0;
}
.form-control:focus {
  border-color: #ff8680;
  box-shadow: 0 0 5px rgba(255, 134, 128, 0.4);
}
</style>
