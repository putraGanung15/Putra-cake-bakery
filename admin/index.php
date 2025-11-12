<?php 
session_start();
if (isset($_SESSION['admin'])) {
  header('location:halaman_utama.php');
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Toko Roti Putra</title>
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="../css/style.css">
  <link rel="stylesheet" type="text/css" href="../css/bootstrap-theme.css">
  <script src="../js/jquery.js"></script>
  <script src="../js/bootstrap.min.js"></script>

  <style>
    /* Tambahan styling biar tampilan lebih elegan */
    body {
      background: linear-gradient(135deg, #ffe5ec, #fff);
      font-family: 'Poppins', sans-serif;
    }

    .modal-content {
      border-radius: 15px;
      overflow: hidden;
      border: none;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    .modal-header {
      text-align: center;
      background-color: #ff8680;
      color: white;
      border-bottom: none;
      padding: 25px;
    }

    .modal-header img {
      width: 70px;
      height: 70px;
      margin-bottom: 10px;
      border-radius: 50%;
      object-fit: cover;
    }

    .btn-warning {
      background-color: #ff8680;
      border: none;
    }

    .btn-warning:hover {
      background-color: #ff6b6b;
    }

    .form-control {
      border-radius: 10px;
    }

    .modal-footer {
      text-align: center;
      padding-bottom: 25px;
    }
  </style>
</head>
<body>
  <script type="text/javascript">
    alert('SEKEDAR MEMBERI INFORMASI KEPADA PAK BAMABANG UNTUK LOGIN ADMIN \n\nUsername = admin \nPassword = admin');
  </script>

  <script type="text/javascript">
    $(document).ready(function() {
      $("#target").click();
    });
  </script>

  <input type="hidden" class="btn btn-primary" id="target" data-toggle="modal" data-target="#exampleModal" data-whatever="@getbootstrap">

  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">

        <div class="modal-header">
          
          <h4 class="modal-title" id="exampleModalLabel"><b>LOGIN ADMIN</b></h4>
        </div>

        <div class="modal-body">
          <form action="proses/login.php" method="POST">
            <div class="form-group">
              <label class="control-label">Username</label>
              <input type="text" class="form-control" placeholder="Masukkan Username" name="user" autofocus autocomplete="off">
            </div>
            <div class="form-group">
              <label class="control-label">Password</label>
              <input type="password" class="form-control" placeholder="Masukkan Password" name="pass" autocomplete="off">
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-warning btn-block">Login</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</body>
</html>
