<?php
include_once('cheader.php');
include_once('../dboperation.php');
$obj = new dboperation();
$sql2 = "select * from tbl_company";
$result2 = $obj->executequery($sql2); 
?>
<div class="carousel-inner" role="listbox">
    <div class="carousel-item active" style="height: 967px;">
        <img src="img/carousel-2.jpg" class="img-fluid w-100" alt="First slide" style="   height: 1090px;" />
        <div class="carousel-caption">
            <div class="container py-4">
                <div class="row g-5">
                    <div class="col-lg-12 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s"
                        style="animation-delay: 1s;">
                        <div class="bg-secondary rounded p-5" style="width: 675px;margin-left: 301px;margin-top: 4px;">
                            <h4 class="text-white mb-4">Add Your Vehicle</h4>
                            <!-- added id="vehicleForm" and novalidate for custom validation -->
                            <form id="vehicleForm" method="post" enctype="multipart/form-data" action ="vehicleaction.php" novalidate>
                                <div class="row g-3">
                                    <!-- s -->
                                     <div class="col-12">
                                        <select class="form-select" aria-label="Default select example" name ="companyid" id="company" required>
                                            <option selected value="">Select Company</option>
                                           <?php
                                           while($display =  mysqli_fetch_array($result2))
                                           {
                                           ?>
                                            <option value="<?php echo $display['companyid']; ?>"><?php echo $display['companyname']; ?></option>
                                           <?php
                                           }
                                           ?>
                                        </select>
                                        <div class="invalid-feedback d-none">Please select a company.</div>
                                    </div>
                                    <div class="col-12">
                                        <select class="form-select" aria-label="Default select example" name ="modelid" id="model" required>
                                            <option selected value="">Select Car Model</option>
                                        </select>
                                        <div class="invalid-feedback d-none">Please select a model.</div>
                                    </div>
                                    <!-- s -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Vehicle</span>
                                            </div>
                                            <input id="vehicleName" class="form-control" type="text" name ="vehicle" 
                                                placeholder="Enter Your Vehicle Name"
                                                aria-label="Enter Your Vehicle Name" required>
                                        </div>
                                        <div class="invalid-feedback d-none">Please enter vehicle name.</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Image 1</span>
                                            </div>
                                            <input id="image1" class="form-control" type="file" name ="image1" accept="image/*" required>
                                        </div>
                                        <div class="invalid-feedback d-none">Please upload image 1.</div>
                                    </div>
                                 <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Image 2</span>
                                            </div>
                                            <input id="image2" class="form-control" type="file" name ="image2" accept="image/*" required>
                                        </div>
                                        <div class="invalid-feedback d-none">Please upload image 2.</div>
                                    </div>
                                    <!-- New fields: Transmission, Seat, Model Year -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Transmission</span>
                                            </div>
                                            <select id="transmission" class="form-select" name="transmission" aria-label="Transmission" required>
                                                <option selected value="">Select Transmission</option>
                                                <option value="Auto">Automatic</option>
                                                <option value="Manual">Manual</option>
                                            </select>
                                        </div>
                                        <div class="invalid-feedback d-none">Please select transmission.</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Seat</span>
                                            </div>
                                            <input id="seat" class="form-control" type="number" min="1" name="seat" placeholder="Number of Seats" aria-label="Number of Seats" required>
                                        </div>
                                        <div class="invalid-feedback d-none">Please enter number of seats (>=1).</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Model Year</span>
                                            </div>
                                            <input id="model_year" class="form-control" type="number" min="1900" max="2099" name="model_year" placeholder="Model Year" aria-label="Model Year" required>
                                        </div>
                                        <div class="invalid-feedback d-none">Please enter a valid model year.</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Per Day Amount</span>
                                            </div>
                                            <input id="per_day_amount" class="form-control" type="number" min="0" name ="per_day_amount"
                                                placeholder="Enter Your Vehicle Per Day Amount"
                                                aria-label="Enter Your Vehicle Name" required>
                                        </div>
                                        <div class="invalid-feedback d-none">Please enter a valid per day amount.</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Per KM Amount</span>
                                            </div>
                                            <input id="per_km_amount" class="form-control" type="number" min="0" name ="per_km_amount"
                                                placeholder="Enter Your Vehicle Per KM Amount"
                                                aria-label="Enter Your Vehicle Name" required>
                                        </div>
                                        <div class="invalid-feedback d-none">Please enter a valid per km amount.</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Fuel Type</span>
                                            </div>
                                            <select id="fuel_type" class="form-select" aria-label="Default select example" name="fuel_type" required>
                                            <option selected value="">Select Car Fuel Type</option>
                                            <option value="petrol">Petrol</option>
                                            <option value="diesel">Diesel</option>
                                        </select>
                                        </div>
                                        <div class="invalid-feedback d-none">Please select fuel type.</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">Registration Number</span>
                                            </div>
                                            <input id="regno" class="form-control" type="text" name ="regno"
                                                placeholder="Eg: KL-01-AB-1234 or KA01AB1234"
                                                aria-label="Enter Your Vehicle Registration Number" required>
                                        </div>
                                        <div class="invalid-feedback d-none">Enter a valid registration number (e.g. KL-01-AB-1234).</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <span class="ms-1">RC Number</span>
                                            </div>
                                            <input id="rc_number" class="form-control" type="text" name ="rc_number"
                                                placeholder="Enter Your Vehicle RC Number"
                                                aria-label="Enter Your Vehicle RC Number" required>
                                        </div>
                                        <div class="invalid-feedback d-none">Enter a valid RC number (6–20 chars, must include letters and numbers).</div>
                                    </div>
                                    <div class="col-12">
                                        <button id="submitBtn" type="submit" name="submit" class="btn btn-light w-100 py-2">Register Now</button>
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
        xhr.open('POST', 'getmodel.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // Expecting <option> list as response
                modelSel.innerHTML = '<option value="">Select Car Model</option>' + xhr.responseText;
            }
        };
        xhr.send('companyid=' + encodeURIComponent(companyId));
    });
});

// Validation for the vehicle registration form
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('vehicleForm');
    if (!form) return;

    function showError(el, msg) {
        const fb = el.parentNode.querySelector('.invalid-feedback');
        if (fb) {
            fb.textContent = msg;
            fb.classList.remove('d-none');
        } else {
            const div = document.createElement('div');
            div.className = 'invalid-feedback d-block';
            div.style.color = '#f44336';
            div.style.fontWeight = '600';
            div.style.marginTop = '6px';
            div.textContent = msg;
            el.parentNode.appendChild(div);
        }
        el.classList.add('is-invalid');
    }
    function clearError(el) {
        el.classList.remove('is-invalid');
        const fb = el.parentNode.querySelector('.invalid-feedback');
        if (fb) fb.classList.add('d-none');
    }

    // registration no pattern (Indian-style tolerant): e.g. KL-01-AB-1234 or KA01AB1234
    const regNoPattern = /^[A-Z]{2}-?\d{1,2}-?[A-Z]{1,3}-?\d{1,4}$/i;
    // RC number: alphanumeric, optional dashes/spaces; require mix of letters and digits (6-20 chars after stripping separators)
    // const rcPattern = /^[A-Z0-9\-]{6,20}$/i;

    form.addEventListener('submit', function (e) {
        let valid = true;

        // required list
        const requiredIds = ['company','model','vehicleName','image1','image2','transmission','seat','model_year','per_day_amount','per_km_amount','fuel_type','regno','rc_number'];
        requiredIds.forEach(id => {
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

        // registration pattern
        const regnoEl = document.getElementById('regno');
        const regVal = regnoEl.value.trim();
        if (!regNoPattern.test(regVal)) {
            showError(regnoEl, 'Registration number format is invalid (e.g. KL-01-AB-1234).');
            regnoEl.focus();
            e.preventDefault();
            return;
        }

        // RC pattern
        const rcEl = document.getElementById('rc_number');
        const rcVal = (rcEl.value || '').trim();
        // remove separators (spaces, dashes, slashes, dots) to validate core alphanumerics
        const rcClean = rcVal.replace(/[^A-Za-z0-9]/g, '');
        if (rcClean.length < 6 || rcClean.length > 20 || !/[A-Za-z]/.test(rcClean) || !/[0-9]/.test(rcClean)) {
            showError(rcEl, 'RC must be 6–20 alphanumeric chars and include both letters and numbers.');
            rcEl.focus();
            e.preventDefault();
            return;
        }

        // all good — allow submit
    });

    // clear errors when user edits fields
    form.querySelectorAll('input, select').forEach(function(el){
        el.addEventListener('input', function(){ clearError(el); });
        el.addEventListener('change', function(){ clearError(el); });
    });
});
</script>
<?php
include_once('cfooter.php');
?>