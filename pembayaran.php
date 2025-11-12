<?php
include 'header.php';
$invoice = $_GET['invoice'];
?>

<div class="container py-5">
  <h2 class="mb-4" style="border-bottom: 4px solid #ff8680; display:inline-block;">
    <b>Pilih Metode Pembayaran</b>
  </h2>
  <p>Nomor Invoice: <b><?= htmlspecialchars($invoice); ?></b></p>
  <p>Silakan pilih metode pembayaran:</p>

  <div class="row text-center mt-5">

    <!-- BCA -->
    <div class="col-6 col-md-3 mb-4">
      <div class="payment-card" data-metode="bca">
        <div class="checkmark">
          <svg viewBox="0 0 52 52">
            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="checkmark__check" fill="none" d="M14 27l7 7 16-16"/>
          </svg>
        </div>
        <div class="payment-img">
          <img src="image/payment/bca.jpeg" alt="BCA">
        </div>
        <div class="payment-name">BCA</div>
      </div>
    </div>

    <!-- DANA -->
    <div class="col-6 col-md-3 mb-4">
      <div class="payment-card" data-metode="dana">
        <div class="checkmark">
          <svg viewBox="0 0 52 52">
            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="checkmark__check" fill="none" d="M14 27l7 7 16-16"/>
          </svg>
        </div>
        <div class="payment-img">
          <img src="image/payment/dana.jpeg" alt="DANA">
        </div>
        <div class="payment-name">DANA</div>
      </div>
    </div>

    <!-- OVO -->
    <div class="col-6 col-md-3 mb-4">
      <div class="payment-card" data-metode="ovo">
        <div class="checkmark">
          <svg viewBox="0 0 52 52">
            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="checkmark__check" fill="none" d="M14 27l7 7 16-16"/>
          </svg>
        </div>
        <div class="payment-img">
          <img src="image/payment/ovo.jpeg" alt="OVO">
        </div>
        <div class="payment-name">OVO</div>
      </div>
    </div>

    <!-- GOPAY -->
    <div class="col-6 col-md-3 mb-4">
      <div class="payment-card" data-metode="gopay">
        <div class="checkmark">
          <svg viewBox="0 0 52 52">
            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="checkmark__check" fill="none" d="M14 27l7 7 16-16"/>
          </svg>
        </div>
        <div class="payment-img">
          <img src="image/payment/gopay.jpeg" alt="Gopay">
        </div>
        <div class="payment-name">Gopay</div>
      </div>
    </div>

  </div>

  <div class="text-center mt-4">
    <a id="bayarBtn" href="#" class="btn btn-sm" style="background-color:#ff8680; color:white; border-radius:8px; padding:10px 20px; font-size:15px; display:none;">
      Lanjutkan Pembayaran
    </a>
  </div>
</div>

<style>
.payment-card {
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  align-items: center;
  text-decoration: none;
  border: 2px solid #ff8680;
  border-radius: 15px;
  background: #fff;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  height: 200px;
  width: 100%;
  overflow: hidden;
  cursor: pointer;
}

.payment-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 15px rgba(0,0,0,0.2);
}

.payment-img {
  width: 100%;
  height: 150px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
}

.payment-img img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  transition: transform 0.3s ease;
}

.payment-card:hover .payment-img img {
  transform: scale(1.05);
}

.payment-name {
  font-weight: bold;
  padding: 5px 0 10px 0;
  color: #333;
}

.payment-card.selected {
  border: 3px solid #28a745;
  background-color: #f6fff6;
}

/* === Centang Animasi === */
.checkmark {
  position: absolute;
  top: 8px;
  right: 10px;
  width: 40px;
  height: 40px;
  display: none;
}

.payment-card.selected .checkmark {
  display: block;
}

.checkmark__circle {
  stroke: #28a745;
  stroke-width: 2;
  stroke-dasharray: 166;
  stroke-dashoffset: 166;
  stroke-linecap: round;
  animation: stroke 0.6s forwards;
}

.checkmark__check {
  transform-origin: 50% 50%;
  stroke: #28a745;
  stroke-width: 3;
  stroke-dasharray: 48;
  stroke-dashoffset: 48;
  stroke-linecap: round;
  animation: stroke 0.4s 0.6s forwards;
}

@keyframes stroke {
  100% { stroke-dashoffset: 0; }
}
</style>

<script>
document.querySelectorAll('.payment-card').forEach(card => {
  card.addEventListener('click', () => {
    
    document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('selected'));

   
    card.classList.add('selected');


    const metode = card.getAttribute('data-metode');
    const invoice = "<?= $invoice; ?>";
    const bayarBtn = document.getElementById('bayarBtn');
    bayarBtn.style.display = 'inline-block';
    bayarBtn.href = `bayar.php?invoice=${invoice}&metode=${metode}`;
  });
});
</script>

<?php include 'footer.php'; ?>
