<?php
include 'header.php';
include '../koneksi/koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM kritik_saran ORDER BY tanggal DESC");
?>

<div class="container" style="margin-top:50px;">
  <h2 style="border-bottom:4px solid #ff8680; display:inline-block; padding-bottom:5px;">
    <b>Data Kritik & Saran</b>
  </h2>

  <table class="table table-bordered table-striped" style="margin-top:30px;">
    <thead>
      <tr style="background-color:#ff8680; color:white;">
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Pesan</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no = 1;
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$no}</td>
                <td>{$row['nama']}</td>
                <td>{$row['email']}</td>
                <td>{$row['pesan']}</td>
                <td>{$row['tanggal']}</td>
                <td>
                  <a href='hapus_kritik.php?id={$row['id']}' 
                     class='btn btn-danger btn-sm'
                     onclick=\"return confirm('Yakin ingin menghapus pesan ini?');\">
                     Hapus
                  </a>
                </td>
              </tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
