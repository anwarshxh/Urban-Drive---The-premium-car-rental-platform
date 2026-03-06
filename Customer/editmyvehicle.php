<?php
// session_start();
include_once('cheader.php');
include_once('../dboperation.php');

// Check if user is logged in
if (!isset($_SESSION['customerid'])) {
    header("Location: ../Guest/login.php");
    exit();
}

$obj = new dboperation();
$customerid = $_SESSION['customerid'];

// Get vehicle ID from URL
$vehicleid = isset($_GET['vehicleid']) ? $_GET['vehicleid'] : '';

if (!$vehicleid) {
    echo '<div class="container py-5"><div class="alert alert-danger">No vehicle selected for editing.</div></div>';
    include_once('cfooter.php');
    exit;
}

// Verify the vehicle belongs to the logged-in customer
$checkSql = "SELECT COUNT(*) as count FROM tbl_vehicle WHERE vehicleid = '$vehicleid' AND customerid = '$customerid'";
$checkResult = $obj->executequery($checkSql);
$checkRow = mysqli_fetch_array($checkResult);

if ($checkRow['count'] == 0) {
    echo '<div class="container py-5"><div class="alert alert-danger">Unauthorized access. This vehicle does not belong to you.</div></div>';
    include_once('cfooter.php');
    exit;
}

// Fetch current vehicle data
$vehicleSql = "SELECT v.*, m.modelname, c.companyname, c.companyid as company_id FROM tbl_vehicle v
               JOIN tbl_model m ON v.modelid = m.modelid
               JOIN tbl_company c ON m.companyid = c.companyid
               WHERE v.vehicleid = '$vehicleid'";
$vehicleResult = $obj->executequery($vehicleSql);
$vehicle = mysqli_fetch_array($vehicleResult);

// Fetch all companies for dropdown
$companiesSql = "SELECT * FROM tbl_company ORDER BY companyname";
$companiesResult = $obj->executequery($companiesSql);

// Fetch models for the current company
$modelsSql = "SELECT * FROM tbl_model WHERE companyid = '" . $vehicle['company_id'] . "' ORDER BY modelname";
$modelsResult = $obj->executequery($modelsSql);

// Handle form submission (replaced with server-side validation)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_vehicle'])) {
    $errors = [];

    // Normalize inputs
    $companyid = isset($_POST['companyid']) ? trim($_POST['companyid']) : '';
    $modelid = isset($_POST['modelid']) ? trim($_POST['modelid']) : '';
    $vehiclename = isset($_POST['vehicle']) ? trim($_POST['vehicle']) : '';
    $transmission = isset($_POST['transmission']) ? trim($_POST['transmission']) : '';
    $seat = isset($_POST['seat']) ? trim($_POST['seat']) : '';
    $model_year = isset($_POST['model_year']) ? trim($_POST['model_year']) : '';
    $per_day_amount = isset($_POST['per_day_amount']) ? trim($_POST['per_day_amount']) : '';
    $per_km_amount = isset($_POST['per_km_amount']) ? trim($_POST['per_km_amount']) : '';
    $fuel_type = isset($_POST['fuel_type']) ? trim($_POST['fuel_type']) : '';
    $regno = isset($_POST['regno']) ? trim($_POST['regno']) : '';
    $rc_number = isset($_POST['rc_number']) ? trim($_POST['rc_number']) : '';

    // Required checks
    $required = [
        'Company' => $companyid,
        'Model' => $modelid,
        'Vehicle Name' => $vehiclename,
        'Transmission' => $transmission,
        'Seats' => $seat,
        'Model Year' => $model_year,
        'Per Day Amount' => $per_day_amount,
        'Per KM Amount' => $per_km_amount,
        'Fuel Type' => $fuel_type,
        'Registration Number' => $regno,
        'RC Number' => $rc_number,
    ];
    foreach ($required as $label => $val) {
        if ($val === '' || $val === null) $errors[] = "$label is required.";
    }

    // Basic format and range validation
    if ($companyid !== '' && !ctype_digit($companyid)) $errors[] = "Invalid company selected.";
    if ($modelid !== '' && !ctype_digit($modelid)) $errors[] = "Invalid model selected.";

    if ($seat !== '' && (!ctype_digit($seat) || (int)$seat < 1)) $errors[] = "Seats must be an integer >= 1.";
    if ($model_year !== '' && (!ctype_digit($model_year) || (int)$model_year < 1900 || (int)$model_year > 2099)) $errors[] = "Model year must be between 1900 and 2099.";

    if ($per_day_amount !== '' && !is_numeric($per_day_amount)) $errors[] = "Per day amount must be numeric.";
    if ($per_km_amount !== '' && !is_numeric($per_km_amount)) $errors[] = "Per km amount must be numeric.";
    if (is_numeric($per_day_amount) && (float)$per_day_amount < 0) $errors[] = "Per day amount cannot be negative.";
    if (is_numeric($per_km_amount) && (float)$per_km_amount < 0) $errors[] = "Per km amount cannot be negative.";

    // Allowed values
    $allowedTrans = ['Auto','Manual'];
    if ($transmission !== '' && !in_array($transmission, $allowedTrans)) $errors[] = "Invalid transmission selection.";
    $allowedFuel = ['petrol','diesel'];
    if ($fuel_type !== '' && !in_array($fuel_type, $allowedFuel)) $errors[] = "Invalid fuel type selection.";

    // Registration number pattern (example: KL-01-AB-1234)
    $regNoPattern = '/^[A-Z]{2}-?\d{1,2}-?[A-Z]{1,3}-?\d{1,4}$/i';
    if ($regno !== '' && !preg_match($regNoPattern, $regno)) $errors[] = "Registration number format is invalid (e.g. KL-01-AB-1234).";

    // RC validation: 6-20 alphanumeric and contain letters and numbers
    $rcClean = preg_replace('/[^A-Za-z0-9]/', '', $rc_number);
    if ($rc_number !== '') {
        if (strlen($rcClean) < 6 || strlen($rcClean) > 20) $errors[] = "RC must be 6–20 alphanumeric characters.";
        if (!preg_match('/[A-Za-z]/', $rcClean) || !preg_match('/[0-9]/', $rcClean)) $errors[] = "RC must contain both letters and numbers.";
    }

    // Ensure model belongs to company (if both provided)
    if ($companyid !== '' && $modelid !== '' && ctype_digit($companyid) && ctype_digit($modelid)) {
        $chkSql = "SELECT COUNT(*) as cnt FROM tbl_model WHERE modelid = '$modelid' AND companyid = '$companyid'";
        $chkR = $obj->executequery($chkSql);
        $chkRow = mysqli_fetch_array($chkR);
        if ($chkRow['cnt'] == 0) $errors[] = "Selected model does not belong to the selected company.";
    }

    // Uploaded image validation
    $imgAllowedExt = ['jpg','jpeg','png'];
    $imgAllowedMime = ['image/jpeg','image/png','image/jpg'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    foreach (['image1','image2'] as $imgField) {
        if (isset($_FILES[$imgField]) && $_FILES[$imgField]['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES[$imgField]['tmp_name'];
            $size = $_FILES[$imgField]['size'];
            $mime = function_exists('mime_content_type') ? mime_content_type($tmp) : '';
            $ext = strtolower(pathinfo($_FILES[$imgField]['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $imgAllowedExt) || ($mime && !in_array($mime, $imgAllowedMime))) {
                $errors[] = ucfirst($imgField) . " must be JPG or PNG.";
            }
            if ($size > $maxSize) {
                $errors[] = ucfirst($imgField) . " must be less than 5MB.";
            }
        } elseif (isset($_FILES[$imgField]) && $_FILES[$imgField]['error'] !== UPLOAD_ERR_NO_FILE && $_FILES[$imgField]['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Error uploading " . $imgField . ".";
        }
    }

    // If no errors, process uploads and update DB
    if (empty($errors)) {
        // Keep existing images by default
        $image1 = $vehicle['image1'];
        $image2 = $vehicle['image2'];

        if (isset($_FILES['image1']) && $_FILES['image1']['error'] === UPLOAD_ERR_OK) {
            $image1_ext = pathinfo($_FILES['image1']['name'], PATHINFO_EXTENSION);
            $image1 = time() . '_1.' . $image1_ext;
            move_uploaded_file($_FILES['image1']['tmp_name'], '../uploads/' . $image1);
        }

        if (isset($_FILES['image2']) && $_FILES['image2']['error'] === UPLOAD_ERR_OK) {
            $image2_ext = pathinfo($_FILES['image2']['name'], PATHINFO_EXTENSION);
            $image2 = time() . '_2.' . $image2_ext;
            move_uploaded_file($_FILES['image2']['tmp_name'], '../uploads/' . $image2);
        }

        // Update query
        $updateSql = "UPDATE tbl_vehicle SET 
                      modelid = '$modelid',
                      vehiclename = '$vehiclename',
                      transmission = '$transmission',
                      seat = '$seat',
                      model_year = '$model_year',
                      perdayamount = '$per_day_amount',
                      perkmamount = '$per_km_amount',
                      fuel_type = '$fuel_type',
                      registrationnumber = '$regno',
                      rc_number = '$rc_number',
                      image1 = '$image1',
                      image2 = '$image2'
                      WHERE vehicleid = '$vehicleid' AND customerid = '$customerid'";

        if ($obj->executequery($updateSql)) {
            echo '<script>alert("Vehicle updated successfully!"); window.location.href="myvehicle.php";</script>';
            exit;
        } else {
            $errors[] = "Error updating vehicle. Please try again.";
        }
    }
}
?>

<div class="carousel-inner" role="listbox">
    <div class="carousel-item active" style="height: 1200px;">
        <img src="img/carousel-2.jpg" class="img-fluid w-100" alt="Edit Vehicle" style="height: 1200px;" />
        <div class="carousel-caption">
            <div class="container py-4">
                <div class="row g-5">
                    <div class="col-lg-12 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s"
                        style="animation-delay: 1s;">
                        <div class="bg-secondary rounded p-5" style="width: 675px;margin-left: 301px;margin-top: 4px;">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="text-white mb-0">Edit Vehicle</h4>
                                <a href="myvehicle.php" class="btn btn-light btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Back to My Vehicles
                                </a>
                            </div>
                            
                           
                            <!-- Display server-side errors if any -->
                            <?php if (!empty($errors)): ?>
                            <div class="container py-3">
                                <div class="alert alert-danger">
                                    <ul style="margin-bottom:0;">
                                        <?php foreach ($errors as $err): ?>
                                        <li><?php echo htmlspecialchars($err); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <form id="editVehicleForm" method="post" enctype="multipart/form-data" action="editmyvehicle.php?vehicleid=<?php echo $vehicleid; ?>" novalidate>
                                <input type="hidden" name="vehicleid" value="<?php echo $vehicleid; ?>">
                                <div class="row g-3">
                                    <!-- Company Selection -->
                                    <div class="col-12">
                                        <select class="form-select" name="companyid" id="company" required>
                                            <option value="">Select Company</option>
                                            <?php
                                            mysqli_data_seek($companiesResult, 0); // Reset pointer
                                            while($company = mysqli_fetch_array($companiesResult)) {
                                                $selected = ($company['companyid'] == $vehicle['company_id']) ? 'selected' : '';
                                                echo '<option value="' . $company['companyid'] . '" ' . $selected . '>' . $company['companyname'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    
                                    <!-- Model Selection -->
                                    <div class="col-12">
                                        <select class="form-select" name="modelid" id="model" required>
                                            <option value="">Select Car Model</option>
                                            <?php
                                            while($model = mysqli_fetch_array($modelsResult)) {
                                                $selected = ($model['modelid'] == $vehicle['modelid']) ? 'selected' : '';
                                                echo '<option value="' . $model['modelid'] . '" ' . $selected . '>' . $model['modelname'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    
                                    <!-- Vehicle Name -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Vehicle Name</span>
                                            </div>
-                                            <input class="form-control" type="text" name="vehicle" 
+                                            <input id="vehicleName" class="form-control" type="text" name="vehicle" 
                                                value="<?php echo htmlspecialchars($vehicle['vehiclename']); ?>"
                                                placeholder="Enter Your Vehicle Name" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Current Images Display -->
                                    <div class="col-12">
                                        <label class="text-white mb-2">Current Images:</label>
                                        <div class="row">
                                            <div class="col-6">
                                                <img src="../uploads/<?php echo $vehicle['image1']; ?>" 
                                                     class="img-fluid rounded" style="height: 100px; object-fit: cover;">
                                                <small class="text-white d-block">Current Image 1</small>
                                            </div>
                                            <div class="col-6">
                                                <img src="../uploads/<?php echo $vehicle['image2']; ?>" 
                                                     class="img-fluid rounded" style="height: 100px; object-fit: cover;">
                                                <small class="text-white d-block">Current Image 2</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Image 1 -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">New Image 1</span>
                                            </div>
-                                            <input class="form-control" type="file" name="image1" accept="image/*">
+                                            <input id="image1" class="form-control" type="file" name="image1" accept="image/*">
                                        </div>
                                        <small class="text-white">Leave empty to keep current image</small>
                                    </div>
                                    
                                    <!-- Image 2 -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">New Image 2</span>
                                            </div>
-                                            <input class="form-control" type="file" name="image2" accept="image/*">
+                                            <input id="image2" class="form-control" type="file" name="image2" accept="image/*">
                                        </div>
                                        <small class="text-white">Leave empty to keep current image</small>
                                    </div>
                                    
                                    <!-- Transmission -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Transmission</span>
                                            </div>
-                                            <select class="form-select" name="transmission" required>
+                                            <select id="transmission" class="form-select" name="transmission" required>
                                                <option value="">Select Transmission</option>
                                                <option value="Auto" <?php echo ($vehicle['transmission'] == 'Auto') ? 'selected' : ''; ?>>Automatic</option>
                                                <option value="Manual" <?php echo ($vehicle['transmission'] == 'Manual') ? 'selected' : ''; ?>>Manual</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Seat -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Seats</span>
                                            </div>
-                                            <input class="form-control" type="number" min="1" name="seat" 
-                                                value="<?php echo htmlspecialchars($vehicle['seat']); ?>"
+                                            <input id="seat" class="form-control" type="number" min="1" name="seat" 
+                                                value="<?php echo htmlspecialchars($vehicle['seat']); ?>"
                                                placeholder="Number of Seats" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Model Year -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Model Year</span>
                                            </div>
-                                            <input class="form-control" type="number" min="1900" max="2099" name="model_year" 
-                                                value="<?php echo htmlspecialchars($vehicle['year']); ?>"
+                                            <input id="model_year" class="form-control" type="number" min="1900" max="2099" name="model_year" 
+                                                value="<?php echo htmlspecialchars($vehicle['year']); ?>"
                                                placeholder="Model Year" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Per Day Amount -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Per Day Amount</span>
                                            </div>
-                                            <input class="form-control" type="number" min="0" name="per_day_amount"
-                                                value="<?php echo htmlspecialchars($vehicle['perdayamount']); ?>"
+                                            <input id="per_day_amount" class="form-control" type="number" min="0" name="per_day_amount"
+                                                value="<?php echo htmlspecialchars($vehicle['perdayamount']); ?>"
                                                placeholder="Enter Per Day Amount" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Per KM Amount -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Per KM Amount</span>
                                            </div>
-                                            <input class="form-control" type="number" min="0" name="per_km_amount"
-                                                value="<?php echo htmlspecialchars($vehicle['perkm']); ?>"
+                                            <input id="per_km_amount" class="form-control" type="number" min="0" name="per_km_amount"
+                                                value="<?php echo htmlspecialchars($vehicle['perkm']); ?>"
                                                placeholder="Enter Per KM Amount" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Fuel Type -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Fuel Type</span>
                                            </div>
-                                            <select class="form-select" name="fuel_type" required>
+                                            <select id="fuel_type" class="form-select" name="fuel_type" required>
                                                <option value="">Select Fuel Type</option>
                                                <option value="petrol" <?php echo ($vehicle['fueltype'] == 'petrol') ? 'selected' : ''; ?>>Petrol</option>
                                                <option value="diesel" <?php echo ($vehicle['fueltype'] == 'diesel') ? 'selected' : ''; ?>>Diesel</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Registration Number -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Registration Number</span>
                                            </div>
-                                            <input class="form-control" type="text" name="regno"
-                                                value="<?php echo htmlspecialchars($vehicle['regno']); ?>"
+                                            <input id="regno" class="form-control" type="text" name="regno"
+                                                value="<?php echo htmlspecialchars($vehicle['regno']); ?>"
                                                placeholder="Enter Registration Number" required>
                                        </div>
                                    </div>
                                    
                                    <!-- RC Number -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">RC Number</span>
                                            </div>
-                                            <input class="form-control" type="text" name="rc_number"
-                                                value="<?php echo htmlspecialchars($vehicle['rcnumber']); ?>"
+                                            <input id="rc_number" class="form-control" type="text" name="rc_number"
+                                                value="<?php echo htmlspecialchars($vehicle['rcnumber']); ?>"
                                                placeholder="Enter RC Number" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="col-12">
                                        <button type="submit" name="update_vehicle" class="btn btn-light w-100 py-2">
                                            <i class="fas fa-save me-2"></i>Update Vehicle
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Populate models when a company is selected
document.addEventListener('DOMContentLoaded', function () {
    var companySel = document.getElementById('company');
    var modelSel = document.getElementById('model');
    
    if (!companySel || !modelSel) return;

    companySel.addEventListener('change', function () {
        var companyId = this.value;
        // Reset models
        modelSel.innerHTML = '<option value="">Select Car Model</option>';
        if (!companyId) return;

        // Fetch models for selected company
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '../Admin/getmodel.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                modelSel.innerHTML = '<option value="">Select Car Model</option>' + xhr.responseText;
            }
        };
        xhr.send('companyid=' + encodeURIComponent(companyId));
    });
});

// Validation for edit vehicle form
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('editVehicleForm');
    if (!form) return;

    function showError(el, msg) {
        // find .invalid-feedback inside the same column or create one
        let fb = el.closest('.input-group') ? el.closest('.input-group').parentNode.querySelector('.invalid-feedback') : null;
        if (!fb) {
            fb = document.createElement('div');
            fb.className = 'invalid-feedback d-block';
            fb.style.color = '#f44336';
            fb.style.marginTop = '6px';
            if (el.parentNode) el.parentNode.appendChild(fb);
        }
        fb.textContent = msg;
        fb.classList.remove('d-none');
        el.classList.add('is-invalid');
    }

    function clearError(el) {
        el.classList.remove('is-invalid');
        const fb = el.closest('.input-group') ? el.closest('.input-group').parentNode.querySelector('.invalid-feedback') : null;
        if (fb) fb.classList.add('d-none');
    }

    const regNoPattern = /^[A-Z]{2}-?\d{1,2}-?[A-Z]{1,3}-?\d{1,4}$/i;

    form.addEventListener('submit', function (e) {
        let valid = true;
        // list of required ids
        const required = ['company','model','vehicleName','transmission','seat','model_year','per_day_amount','per_km_amount','fuel_type','regno','rc_number'];
        required.forEach(id => {
            const el = document.getElementById(id);
            if (!el) { valid = false; return; }
            clearError(el);
            const val = (el.type === 'file') ? (el.files && el.files.length ? el.files[0].name : '') : (el.value || '').toString().trim();
            if (!val) {
                showError(el, 'This field is required.');
                if (valid) el.focus();
                valid = false;
            }
        });

        if (!valid) {
            e.preventDefault();
            return;
        }

        // numeric checks
        const seat = parseInt(document.getElementById('seat').value, 10);
        if (isNaN(seat) || seat < 1) {
            showError(document.getElementById('seat'), 'Enter a valid number of seats (>=1).');
            document.getElementById('seat').focus();
            e.preventDefault();
            return;
        }

        const year = parseInt(document.getElementById('model_year').value, 10);
        if (isNaN(year) || year < 1900 || year > 2099) {
            showError(document.getElementById('model_year'), 'Enter a valid model year (1900–2099).');
            document.getElementById('model_year').focus();
            e.preventDefault();
            return;
        }

        const perDay = parseFloat(document.getElementById('per_day_amount').value);
        if (isNaN(perDay) || perDay < 0) {
            showError(document.getElementById('per_day_amount'), 'Enter a valid per day amount.');
            document.getElementById('per_day_amount').focus();
            e.preventDefault();
            return;
        }

        const perKm = parseFloat(document.getElementById('per_km_amount').value);
        if (isNaN(perKm) || perKm < 0) {
            showError(document.getElementById('per_km_amount'), 'Enter a valid per km amount.');
            document.getElementById('per_km_amount').focus();
            e.preventDefault();
            return;
        }

        // Registration number
        const regEl = document.getElementById('regno');
        const regVal = (regEl.value || '').trim();
        if (!regNoPattern.test(regVal)) {
            showError(regEl, 'Registration number format is invalid (e.g. KL-01-AB-1234).');
            regEl.focus();
            e.preventDefault();
            return;
        }

        // RC validation: strip non-alphanumerics, require 6-20 chars, include letters and numbers
        const rcEl = document.getElementById('rc_number');
        const rcVal = (rcEl.value || '').trim();
        const rcClean = rcVal.replace(/[^A-Za-z0-9]/g, '');
        if (rcClean.length < 6 || rcClean.length > 20 || !/[A-Za-z]/.test(rcClean) || !/[0-9]/.test(rcClean)) {
            showError(rcEl, 'RC must be 6–20 alphanumeric chars and include both letters and numbers.');
            rcEl.focus();
            e.preventDefault();
            return;
        }

        // Image checks if user provided new files
        const imgAllowed = ['image/jpeg','image/png','image/jpg'];
        const maxSize = 5 * 1024 * 1024; // 5MB
        ['image1','image2'].forEach(function(id){
            const inp = document.getElementById(id);
            if (!inp) return;
            if (inp.files && inp.files.length) {
                const f = inp.files[0];
                if (imgAllowed.indexOf(f.type) === -1) {
                    showError(inp, 'Allowed image types: JPG, PNG.');
                    valid = false;
                } else if (f.size > maxSize) {
                    showError(inp, 'Image too large. Max 5MB.');
                    valid = false;
                }
            }
        });

        if (!valid) {
            e.preventDefault();
            return;
        }

        // allow submit
    });

    // clear errors on input/change
    form.querySelectorAll('input, select').forEach(function(el){
        el.addEventListener('input', function(){ clearError(el); });
        el.addEventListener('change', function(){ clearError(el); });
    });
});
</script>

<?php include_once('cfooter.php'); ?>
