<?php
include("cheader.php");
include_once('../dboperation.php');
$obj = new dboperation();
$requestid=$_GET['id'];
$sql ="select r.*, v.vehiclename, v.image1 from tbl_request r 
       LEFT JOIN tbl_vehicle v ON r.vehicleid = v.vehicleid 
       where r.requestid='$requestid'";
$result=$obj->executequery($sql);
$display=mysqli_fetch_array($result);
?>

<style>
.payment-section {
    background: linear-gradient(135deg, #ffb3ba 0%, #ffc0cb 100%);
    min-height: 100vh;
    padding: 2rem 0;
}
.payment-card {
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    border: none;
    border-radius: 20px;
    overflow: hidden;
}
.payment-header {
    background: linear-gradient(135deg, #ff6b7a 0%, #e55d75 100%);
    color: white;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 4px 15px rgba(255, 107, 122, 0.3);
}
.amount-display {
    background: linear-gradient(135deg, #fff5f7 0%, #ffe8ea 100%);
    border: 2px solid #ffccd5;
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    margin-bottom: 2rem;
    box-shadow: 0 8px 25px rgba(255, 181, 186, 0.2);
}
.saved-card {
    border: 1px solid #ffccd5;
    border-radius: 15px;
    padding: 1rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #fff 0%, #fff8f9 100%);
    box-shadow: 0 3px 10px rgba(255, 181, 186, 0.1);
}
.saved-card:hover {
    border-color: #ff8a95;
    box-shadow: 0 8px 20px rgba(255, 138, 149, 0.2);
    transform: translateY(-2px);
}
.form-control {
    border-radius: 10px;
    border: 2px solid #ffccd5;
    padding: 0.75rem 1rem;
    background: #fff8f9;
    transition: all 0.3s ease;
}
.form-control:focus {
    border-color: #ff8a95;
    box-shadow: 0 0 0 0.2rem rgba(255, 138, 149, 0.25);
    background: #fff;
}
.btn-pay {
    background: linear-gradient(135deg, #ff6b7a 0%, #e55d75 100%);
    border: none;
    border-radius: 15px;
    padding: 1rem 2rem;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(255, 107, 122, 0.3);
}
.btn-pay:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(255, 107, 122, 0.4);
    background: linear-gradient(135deg, #ff5a6b 0%, #d44d66 100%);
}
.vehicle-info {
    background: linear-gradient(135deg, #fff 0%, #fff8f9 100%);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 20px rgba(255, 181, 186, 0.15);
    border: 1px solid #ffccd5;
}
</style>

<section class="payment-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-xl-6">
        <div class="card payment-card">
          <div class="payment-header">
            <h2 class="mb-2"><i class="fas fa-credit-card me-2"></i>Secure Payment</h2>
            <p class="mb-0">Complete your booking with Urban Drive</p>
          </div>
          <div class="card-body p-4">
            
            <!-- Vehicle Info -->
            <div class="vehicle-info">
              <div class="row align-items-center">
                <div class="col-4">
                  <img src="../uploads/<?php echo $display['image1']; ?>" class="img-fluid rounded" style="height:80px;width:100%;object-fit:cover;" alt="Vehicle">
                </div>
                <div class="col-8">
                  <h5 class="mb-1"><?php echo $display['vehiclename']; ?></h5>
                  <p class="text-muted mb-2">Booking ID: #<?php echo $requestid; ?></p>
                  <small class="text-muted">From: <?php echo $display['startdate']; ?> | To: <?php echo $display['enddate']; ?></small>
                </div>
              </div>
            </div>

            <!-- Amount Display -->
            <div class="amount-display">
              <h6 class="text-muted mb-2">Total Amount</h6>
              <h2 class="text-danger mb-0">₹<?php echo number_format($display['totalamount'], 2); ?></h2>
              <small class="text-muted">Inclusive of all taxes</small>
            </div>
            <form action="paymentaction.php" method="post">
              <input type="hidden" name="requestid" value="<?php echo $requestid; ?>">
              <input type="hidden" name="totalamount" value="<?php echo $display['totalamount']; ?>">
              
              <!-- Saved Cards Section -->
              <div class="mb-4">
                <h5 class="mb-3"><i class="fas fa-bookmark me-2"></i>Saved Payment Methods</h5>
                
                <div class="saved-card">
                  <div class="d-flex align-items-center">
                    <img src="https://img.icons8.com/color/48/000000/mastercard-logo.png" width="40" height="30" alt="Mastercard">
                    <div class="flex-fill mx-3">
                      <h6 class="mb-0">**** **** **** 3193</h6>
                      <small class="text-muted">Expires 12/26</small>
                    </div>
                    <button type="button" class="btn btn-outline-danger btn-sm">Remove</button>
                  </div>
                </div>

                <div class="saved-card">
                  <div class="d-flex align-items-center">
                    <img src="https://img.icons8.com/color/48/000000/visa.png" width="40" height="30" alt="Visa">
                    <div class="flex-fill mx-3">
                      <h6 class="mb-0">**** **** **** 4296</h6>
                      <small class="text-muted">Expires 08/27</small>
                    </div>
                    <button type="button" class="btn btn-outline-danger btn-sm">Remove</button>
                  </div>
                </div>
              </div>

              <!-- Add New Card Section -->
              <div class="mb-4">
                <h5 class="mb-3"><i class="fas fa-plus-circle me-2"></i>Add New Payment Method</h5>
                
                <div class="mb-3">
                  <label class="form-label">Cardholder Name</label>
                  <input id="cardName" name="cardName" type="text" class="form-control" placeholder="Enter full name as on card" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Card Number</label>
                  <!-- enforce digits only (client-side), show small error placeholder -->
                  <input id="cardNumber" name="cardNumber" type="text" inputmode="numeric" pattern="\d{16}" maxlength="19" minlength="16" class="form-control" placeholder="1234567812345678" required>
                  <small id="cardNumberError" class="text-danger" style="display:none;">Card number must be 16 digits.</small>
                </div>

                <div class="row">
                  <div class="col-8">
                    <label class="form-label">Expiry Date (MM/YY)</label>
                    <input id="expiry" name="expiry" type="text" class="form-control" placeholder="MM/YY" maxlength="5" pattern="^(0[1-9]|1[0-2])\/\d{2}$" required>
                    <small id="expiryError" class="text-danger" style="display:none;">Enter expiry as MM/YY and ensure it's not expired.</small>
                  </div>
                  <div class="col-4">
                    <label class="form-label">CVV</label>
                    <input id="cvv" name="cvv" type="password" class="form-control" placeholder="123" maxlength="3" pattern="\d{3}" required>
                    <small id="cvvError" class="text-danger" style="display:none;">CVV must be 3 digits.</small>
                  </div>
                </div>
              </div>

              <!-- Payment Button -->
              <button id="payBtn" type="submit" class="btn btn-pay btn-success w-100">
                <i class="fas fa-lock me-2"></i>Pay ₹<?php echo number_format($display['totalamount'], 2); ?> Securely
              </button>
              
              <div class="text-center mt-3">
                <small class="text-muted">
                  <i class="fas fa-shield-alt me-1"></i>
                  Your payment information is encrypted and secure
                </small>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include("cfooter.php"); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.querySelector('form[action="paymentaction.php"]') || document.querySelector('form');
  if (!form) return;

  function show(el, msg) {
    el.textContent = msg;
    el.style.display = 'block';
  }
  function hide(el) {
    el.style.display = 'none';
  }

  form.addEventListener('submit', function (e) {
    let valid = true;

    // Card number: strip non-digits then check length 16
    const cardNumberInput = document.getElementById('cardNumber');
    const cardNumberError = document.getElementById('cardNumberError');
    const cardNum = cardNumberInput ? cardNumberInput.value.replace(/\s+/g, '').replace(/\D/g,'') : '';
    if (!/^\d{16}$/.test(cardNum)) {
      show(cardNumberError, 'Card number must contain exactly 16 digits.');
      valid = false;
    } else {
      hide(cardNumberError);
    }

    // Expiry: MM/YY format and not expired
    const expiryInput = document.getElementById('expiry');
    const expiryError = document.getElementById('expiryError');
    const expVal = expiryInput ? expiryInput.value.trim() : '';
    const expMatch = expVal.match(/^(\d{2})\/(\d{2})$/);
    if (!expMatch) {
      show(expiryError, 'Expiry must be in MM/YY format.');
      valid = false;
    } else {
      const month = parseInt(expMatch[1], 10);
      const year = 2000 + parseInt(expMatch[2], 10);
      if (month < 1 || month > 12) {
        show(expiryError, 'Expiry month must be between 01 and 12.');
        valid = false;
      } else {
        // expiry is at end of month
        const expiryDate = new Date(year, month, 0, 23, 59, 59);
        const now = new Date();
        // normalize current to end of today
        if (expiryDate < now) {
          show(expiryError, 'Card is expired.');
          valid = false;
        } else {
          hide(expiryError);
        }
      }
    }

    // CVV: exactly 3 digits
    const cvvInput = document.getElementById('cvv');
    const cvvError = document.getElementById('cvvError');
    const cvvVal = cvvInput ? cvvInput.value.trim() : '';
    if (!/^\d{3}$/.test(cvvVal)) {
      show(cvvError, 'CVV must be exactly 3 digits.');
      valid = false;
    } else {
      hide(cvvError);
    }

    if (!valid) {
      e.preventDefault();
      // focus first invalid
      const firstError = document.querySelector('.text-danger[style*="display:block"]');
      if (firstError) {
        const related = firstError.previousElementSibling;
        if (related && related.focus) related.focus();
      }
    } else {
      // replace cardNumber value with digits-only before submit
      if (cardNumberInput) cardNumberInput.value = cardNum;
    }
  });
});
</script>