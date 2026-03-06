<?php
include_once('cheader.php');
// include("../dboperation.php");
$obj = new dboperation();

$customerid = $_SESSION['customerid'];
$vehicleid = $_GET['vehicleid'];

$sql = "select * from tbl_customer where customerid='$customerid'";
$result = $obj->executequery($sql); 
$display = mysqli_fetch_array($result);

$sql = "select * from tbl_vehicle where vehicleid='$vehicleid'";
$result2 = $obj->executequery($sql);
$disp = mysqli_fetch_array($result2);
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<style>
		span {
			color: #ffffffff;
		}
	</style>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

	<title>Booking Form HTML Template</title>

	<!-- Google font -->
	<link href="https://fonts.googleapis.com/css?family=Raleway:400,700" rel="stylesheet">

	<!-- Bootstrap -->
	<link type="text/css" rel="stylesheet" href="booknow/css/bootstrap.min.css" />

	<!-- Custom stlylesheet -->
	<link type="text/css" rel="stylesheet" href="booknow/css/style.css" />
</head>

<body style="background: linear-gradient(120deg, #f8fafc 0%, #e9ecef 100%);">
	<div class="container py-5">
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<div class="card shadow-lg border-0 rounded-4 overflow-hidden">
					<div class="row g-0 align-items-stretch">
						<!-- Car Image Left (image now covers the block) -->
						<div class="col-md-5 bg-dark d-flex align-items-center justify-content-center"
							style="min-height:400px; overflow:hidden;">
							<img src="../uploads/<?php echo $disp['image1']; ?>" alt="Car"
								class="img-fluid rounded-start" style="height:100%; width:100%; object-fit:cover; display:block;">
						</div>
						<!-- Details/Form Right -->
						<div class="col-md-7 p-0">
							<div class="bg-secondary rounded-end p-5 h-100 d-flex flex-column justify-content-center">

								<form id="bookingForm" method="post" action="booknowaction.php" enctype="multipart/form-data" onsubmit="return validateForm(event);">
									<div class="form-header">
										<h2 style="color: #ffffffff">Book Your Vehicle</h2>
									</div>
									<div class="form-group">
										<input class="form-control" type="text" placeholder="Enter your Name"
											value="<?php echo $display['customername']; ?>" readonly
											style="color: #222;">
										<span class="form-label">Name</span>
									</div>
									<div class="form-group">
										<input class="form-control" type="file" name="licence" id="licence" required accept="image/*,application/pdf" style="color: #222;">
										<span class="form-label">Licence Photo</span>
										<small style="color: #c6bfbfff;">*Upload a valid driving licence</small>
										<small id="licenceError" class="text-danger d-none">Please upload a valid licence (JPEG/PNG/PDF, max 5MB).</small>
									</div>
									<div class="form-group">
										<input class="form-control" type="date" name="pickup_date" id="pickup_date" min="<?php echo date('Y-m-d'); ?>" required
											style="color: #222;">
										<span class="form-label">Pick Up Date</span>
										<small id="pickupError" class="text-danger d-none">Please select a valid pick-up date (today or later).</small>
									</div>
									<div class="form-group">
										<input class="form-control" type="date" name="dropoff_date" id="dropoff_date" required
											style="color: #222;">
										<span class="form-label">Drop Off Date</span>
										<small id="dropoffError" class="text-danger d-none">Drop-off date must be the same or after pick-up date.</small>
									</div>
									<div class="form-group">
										<input class="form-control" type="text" placeholder="Amount to Pay" readonly
											id="totalamount" name="totalamount" value="" required style="color: #222;">
										<input type="hidden" id="perdayamount"
											value="<?php echo $disp['perdayamount']; ?>">
										<span class="form-label">Amount Pay</span>
										<small id="totalError" class="text-danger d-none">Total amount could not be calculated. Check dates.</small>
									</div>
									<input type="hidden" name="vehicleid" value="<?php echo $vehicleid; ?>">
									<div class="form-btn">
										<button type="submit" id="submitBtn"
											class="btn btn-primary btn-lg w-100 shadow rounded-pill d-flex align-items-center justify-content-center"
											style="background: linear-gradient(90deg, #007bff 0%, #00c6ff 100%); border: none; font-weight: bold; letter-spacing: 1px; font-size: 1.2rem;">
											<span class="me-2"><i class="fas fa-car"></i></span> Book Now
										</button>
									</div>
								</form>

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


	<script src="../jquery-3.6.0.min.js"></script>
	<script>
		$('.form-control').each(function () {
			floatedLabel($(this));
		});

		$('.form-control').on('input', function () {
			floatedLabel($(this));
		});

		function floatedLabel(input) {
			var $field = input.closest('.form-group');
			if (input.val()) {
				$field.addClass('input-not-empty');
			} else {
				$field.removeClass('input-not-empty');
			}
		}

		// Auto-calculate total amount when dates are selected
		document.addEventListener('DOMContentLoaded', function () {
			const pickup = document.getElementById('pickup_date');
			const dropoff = document.getElementById('dropoff_date');
			const perday = document.getElementById('perdayamount');
			const total = document.getElementById('totalamount');

			function updateTotal() {
				// clear total error if any
				clearFieldError('totalamount','totalError');
				if (pickup.value && dropoff.value) {
					const start = new Date(pickup.value);
					const end = new Date(dropoff.value);
					if (end >= start) {
						// Calculate days (inclusive: 1 day if same date)
						const days = Math.floor((end - start) / (1000 * 3600 * 24)) + 1;
						const amount = days * parseFloat(perday.value || 0);
						total.value = amount;
						clearFieldError('pickup_date','pickupError');
						clearFieldError('dropoff_date','dropoffError');
					} else {
						total.value = '';
					}
				} else {
					total.value = '';
				}
			}
			pickup.addEventListener('change', updateTotal);
			dropoff.addEventListener('change', updateTotal);

			// Validation helpers
			function showFieldError(inputId, errorId, message) {
				const el = document.getElementById(inputId);
				const err = document.getElementById(errorId);
				if (el) el.classList.add('is-invalid');
				if (err) { err.textContent = message; err.classList.remove('d-none'); }
			}
			function clearFieldError(inputId, errorId) {
				const el = document.getElementById(inputId);
				const err = document.getElementById(errorId);
				if (el) el.classList.remove('is-invalid');
				if (err) { err.classList.add('d-none'); }
			}

			// Main form validation
			window.validateForm = function (event) {
				let valid = true;
				// clear previous errors
				['licence','pickup_date','dropoff_date','totalamount'].forEach(id => {
					clearFieldError(id, id === 'licence' ? 'licenceError' : id === 'pickup_date' ? 'pickupError' : id === 'dropoff_date' ? 'dropoffError' : 'totalError');
				});

				// Licence validation
				const licence = document.getElementById('licence');
				if (!licence || !licence.files || licence.files.length === 0) {
					showFieldError('licence','licenceError','Please upload your driving licence.');
					valid = false;
				} else {
					const file = licence.files[0];
					const allowed = ['image/jpeg','image/png','image/jpg','application/pdf'];
					const maxSize = 5 * 1024 * 1024; // 5MB
					if (allowed.indexOf(file.type) === -1) {
						showFieldError('licence','licenceError','Allowed file types: JPG, PNG or PDF.');
						valid = false;
					} else if (file.size > maxSize) {
						showFieldError('licence','licenceError','File too large. Max 5MB.');
						valid = false;
					}
				}

				// Dates validation
				const pickupVal = pickup.value;
				const dropVal = dropoff.value;
				const today = new Date();
				// normalize times for comparison
				if (pickupVal) {
					const p = new Date(pickupVal); p.setHours(0,0,0,0);
					const t = new Date(); t.setHours(0,0,0,0);
					if (p < t) {
						showFieldError('pickup_date','pickupError','Pick-up date cannot be in the past.');
						valid = false;
					}
				} else {
					showFieldError('pickup_date','pickupError','Please select a pick-up date.');
					valid = false;
				}
				if (dropVal) {
					if (pickupVal) {
						const p = new Date(pickupVal); p.setHours(0,0,0,0);
						const d = new Date(dropVal); d.setHours(0,0,0,0);
						if (d < p) {
							showFieldError('dropoff_date','dropoffError','Drop-off date must be same or after pick-up date.');
							valid = false;
						}
					}
				} else {
					showFieldError('dropoff_date','dropoffError','Please select a drop-off date.');
					valid = false;
				}

				// Total amount validation
				const totalVal = parseFloat(total.value || 0);
				if (!(totalVal > 0)) {
					showFieldError('totalamount','totalError','Total amount must be calculated and greater than 0.');
					valid = false;
				}

				if (!valid) {
					// prevent submit and focus first invalid
					if (event) event.preventDefault();
					const firstInvalid = document.querySelector('.is-invalid');
					if (firstInvalid) firstInvalid.scrollIntoView({behavior: 'smooth', block: 'center'});
					return false;
				}

				return true;
			};
		});
	</script>

</body><!-- This templates was made by Colorlib (https://colorlib.com) -->

</html>
<?php
include_once('cfooter.php');
?>