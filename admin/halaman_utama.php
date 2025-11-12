<?php 
include 'header.php';


$result1 = mysqli_query($conn, "SELECT DISTINCT invoice FROM produksi WHERE terima = 0 AND tolak = 0");
$jml1 = mysqli_num_rows($result1);

$result2 = mysqli_query($conn, "SELECT DISTINCT invoice FROM produksi WHERE tolak = 1");
$jml2 = mysqli_num_rows($result2);

$result3 = mysqli_query($conn, "SELECT DISTINCT invoice FROM produksi WHERE terima = 1");
$jml3 = mysqli_num_rows($result3);
?>

<div class="container" style="margin-top: 50px;">
  <h2 style="border-bottom: 4px solid #ff8680; padding-bottom: 10px;"><b>Dashboard Statistik Pesanan</b></h2>
  <div class="row text-center" style="margin-top: 40px;">
    <div class="col-md-4">
      <div style="background-color: #ffe5ec; padding: 30px; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <h4 style="color: #ff8680;">PESANAN BARU</h4>
        <h2 style="font-size: 56pt; color: #333;"><b><?= $jml1; ?></b></h2>
      </div>
    </div>

    <div class="col-md-4">
      <div style="background-color: #ffe5ec; padding: 30px; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <h4 style="color: #ff8680;">PESANAN DIBATALKAN</h4>
        <h2 style="font-size: 56pt; color: #333;"><b><?= $jml2; ?></b></h2>
      </div>
    </div>

    <div class="col-md-4">
      <div style="background-color: #ffe5ec; padding: 30px; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <h4 style="color: #ff8680;">PESANAN DITERIMA</h4>
        <h2 style="font-size: 56pt; color: #333;"><b><?= $jml3; ?></b></h2>
      </div>
    </div>
  </div>

  
  <div class="row" style="margin-top: 80px;">
    <div class="col-md-12">
      <div style="background-color: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <h3 style="color: #ff8680; text-align: center; margin-bottom: 30px;"><b>Grafik Statistik Pesanan</b></h3>
        <canvas id="orderChart" height="120"></canvas>
      </div>
    </div>
  </div>
</div>

 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

  const dataPesanan = {
    labels: ["Pesanan Baru", "Dibatalkan", "Diterima"],
    datasets: [{
      label: 'Jumlah Pesanan',
      data: [<?= $jml1; ?>, <?= $jml2; ?>, <?= $jml3; ?>],
      borderColor: '#ff8680',
      backgroundColor: 'rgba(255,134,128,0.3)',
      borderWidth: 3,
      fill: true,
      tension: 0.4, 
      pointBackgroundColor: '#ff8680',
      pointRadius: 6
    }]
  };

  const config = {
    type: 'line',
    data: dataPesanan,
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: '#ff8680',
          titleColor: '#fff',
          bodyColor: '#fff'
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: { color: '#f3f3f3' },
          ticks: { stepSize: 1 }
        },
        x: {
          grid: { color: '#f3f3f3' }
        }
      }
    }
  };

  const ctx = document.getElementById('orderChart').getContext('2d');
  new Chart(ctx, config);
</script>

<?php 
include 'footer.php';
?>
