<?php
include 'header.php';
$invoice = $_GET['invoice'];
$metode = $_GET['metode'];
?>

<style>
    
    .fade-in {
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    
    .payment-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        padding: 40px;
        margin-top: 40px;
        transition: all 0.3s ease;
    }

    .payment-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
    }

    .payment-title {
        border-bottom: 4px solid #ff8680;
        display: inline-block;
        padding-bottom: 5px;
        margin-bottom: 20px;
        font-weight: bold;
    }

    .payment-info h4 {
        background: linear-gradient(90deg, #ff8680, #ffb6b0);
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        display: inline-block;
        letter-spacing: 1px;
        box-shadow: 0 3px 10px rgba(255, 134, 128, 0.3);
    }

    .btn-wa {
        background: #25d366;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-wa:hover {
        background: #20b358;
        text-decoration: none;
        transform: scale(1.05);
    }

    .small-note {
        color: #777;
        font-size: 14px;
        margin-top: 10px;
    }
</style>

<div class="container fade-in" style="padding: 80px 0 120px 0;">
    <div class="payment-card text-center">
        <h2 class="payment-title">Pembayaran via <?= strtoupper($metode); ?></h2>
        <p>Invoice: <b><?= $invoice; ?></b></p>
        <hr style="margin: 20px auto; width: 80%; border-top: 2px dashed #ddd;">

        <div class="payment-info mt-4">
            <?php if($metode == 'bca'): ?>
                <p>Silakan transfer ke rekening BCA berikut:</p>
                <h4>123-456-7890 a.n <b>Toko Roti Putra</b></h4>
            <?php elseif($metode == 'dana'): ?>
                <p>Silakan kirim ke akun DANA berikut:</p>
                <h4>0878-8642-7720 (Toko Roti Putra)</h4>
            <?php elseif($metode == 'ovo'): ?>
                <p>Silakan kirim ke akun OVO berikut:</p>
                <h4>0878-8642-7720 (Toko Roti Putra)</h4>
            <?php elseif($metode == 'gopay'): ?>
                <p>Silakan kirim ke akun GoPay berikut:</p>
                <h4>0878-8642-7720 (Toko Roti Putra)</h4>
            <?php endif; ?>
        </div>

        <hr style="margin: 30px auto; width: 60%; border-top: 1px solid #ddd;">

        <p>Setelah transfer, kirim bukti pembayaran ke WhatsApp kami:</p>
        <a href="https://wa.me/6287886427720?text=Halo%20Toko%20Roti%20Putra%2C%20saya%20ingin%20konfirmasi%20pembayaran%20untuk%20invoice%20<?= $invoice; ?>"
           class="btn-wa" target="_blank">
           <i class="fa fa-whatsapp"></i> Kirim Bukti Pembayaran
        </a>

        <p class="small-note mt-3">Pastikan jumlah transfer sesuai dengan total tagihan agar pesanan cepat diproses.</p>
    </div>
</div>

<?php include 'footer.php'; ?>
