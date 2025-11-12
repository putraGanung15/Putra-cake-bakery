<?php 
include '../koneksi/koneksi.php';
$kd_cs = $_POST['kode_cs'];
$nama = $_POST['nama'];
$prov = $_POST['prov'];
$kota = $_POST['kota'];
$alamat = $_POST['almt'];
$kopos = $_POST['kopos'];
$tanggal = date('Y-m-d'); 


$kode = mysqli_query($conn, "SELECT invoice FROM produksi ORDER BY invoice DESC LIMIT 1");
$data = mysqli_fetch_assoc($kode);
$num = 0;
if ($data) {
    $num = substr($data['invoice'], 3); 
}
$add = (int)$num + 1;

$format = "INV" . str_pad($add, 4, "0", STR_PAD_LEFT);

$keranjang = mysqli_query($conn, "SELECT * FROM keranjang WHERE kode_customer = '$kd_cs'");

while($row = mysqli_fetch_assoc($keranjang)){
	$kd_produk = $row['kode_produk'];
	$nama_produk = $row['nama_produk'];
	$qty = $row['qty'];
	$harga = $row['harga'];
	$status = "Pesanan Baru";

	mysqli_query($conn, "INSERT INTO produksi 
		VALUES('', '$format', '$kd_cs', '$kd_produk', '$nama_produk', '$qty', '$harga', 
		'$status', '$tanggal', '$prov', '$kota', '$alamat', '$kopos', '0', '0', '0')");
}

$del_keranjang = mysqli_query($conn, "DELETE FROM keranjang WHERE kode_customer = '$kd_cs'");

if($del_keranjang){
	header("Location: ../pembayaran.php?invoice=$format");
	exit;
} else {
	echo "Terjadi kesalahan saat memproses pesanan.";
}
?>
