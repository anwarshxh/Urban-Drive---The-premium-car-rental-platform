<?php
include("gheader.php");
include_once("../dboperation.php");
$sql = "select * from tbl_district";
$obj = new dboperation();
$result = $obj->executequery($sql);
?>
<script src="../jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    $("#districtid").change(function () {
      var district_id = $(this).val();
      $.ajax({
        url: "getlocation.php",
        method: "POST",
        data: { districtid: district_id },
        success: function (response) {
          $("#location").html(response);

          // Ensure options have values: if an option (except placeholder) has empty value,
          // set its value to its trimmed text so validation and JS can rely on value.
          $("#location option").each(function(index, opt){
            var $opt = $(opt);
            var val = ($opt.val() || '').trim();
            var text = ($opt.text() || '').trim();
            if(index === 0){
              // Keep first option as placeholder if it looks like one
              return;
            }
            if(val === '' && text !== ''){
              $opt.val(text);
            }
          });
        },
        error: function () {
          $("#location").html("<option value=''>Error occurred while getting location!</option>");
        }
      });
    });

    // If a district is preselected on load, trigger change to populate locations
    if($("#districtid").val()){
      $("#districtid").trigger('change');
    }
  });
</script>
<div class="carousel-inner" role="listbox">
    <div class="carousel-item active" style="height: 800px;">
        <img src="img/carousel-1.jpg" class="img-fluid w-100" alt="Register" style="height: 800px;" />
        <div class="carousel-caption">
            <div class="container py-4">
                <div class="row g-5">
                    <div class="col-lg-12 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s"
                        style="animation-delay: 1s;">
                        <div class="bg-secondary rounded p-5" style="width: 700px;margin-left: 280px;margin-top: 20px;">
                            <div class="text-center mb-4">
                                <h4 class="text-white mb-2">Join Urban Drive</h4>
                                <p class="text-light mb-0">Create your account to start your journey</p>
                            </div>
                            
                            <!-- added id="regForm" -->
                            <form id="regForm" action="customer_action.php" method="POST">
                                <div class="row g-3">
                                    <!-- Name -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <i class="fas fa-user me-2"></i>
                                                <span class="ms-1">Full Name</span>
                                            </div>
                                            <!-- added id="name" -->
                                            <input id="name" class="form-control" type="text" name="name" 
                                                placeholder="Enter Your Full Name" required pattern="[A-Z][a-zA-Z\s]*" title="Name must start with a capital letter and contain only letters and spaces">
                                        </div>
                                    </div>
                                    
                                    <!-- Email -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <i class="fas fa-envelope me-2"></i>
                                                <span class="ms-1">Email</span>
                                            </div>
                                            <!-- added id="email" -->
                                            <input id="email" class="form-control" type="email" name="email" 
                                                placeholder="Enter Your Email Address" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Contact -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <i class="fas fa-phone me-2"></i>
                                                <span class="ms-1">Contact</span>
                                            </div>
                                            <!-- added id="contact" -->
                                            <input id="contact" class="form-control" type="tel" name="contact" 
                                                placeholder="Enter Your Contact Number" required pattern="[6-9][0-9]{9}" title="Enter a valid 10-digit mobile number starting with 6,7,8, or 9">
                                        </div>
                                    </div>
                                    
                                    <!-- District -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <i class="fas fa-map-marker-alt me-2"></i>
                                                <span class="ms-1">District</span>
                                            </div>
                                            <!-- districtid already present; ensure required -->
                                            <select class="form-select" name="districtid" id="districtid" required>
                                                <option value="">Select Your District</option>
                                                <?php
                                                mysqli_data_seek($result, 0); // Reset pointer
                                                while ($r = mysqli_fetch_array($result)) { ?>
                                                    <option value="<?php echo $r["districtid"]; ?>"><?php echo $r["districtname"]; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Location -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <i class="fas fa-location-arrow me-2"></i>
                                                <span class="ms-1">Location</span>
                                            </div>
                                            <!-- location select already has id="location" -->
                                            <select class="form-select" name="location" id="location" required>
                                                <option value="">Choose Your Location</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Username -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <i class="fas fa-user-circle me-2"></i>
                                                <span class="ms-1">Username</span>
                                            </div>
                                            <!-- added id="username" (already used elsewhere) -->
                                            <input id="username" class="form-control" type="text" name="username" 
                                                placeholder="Create a Username" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Password -->
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                <i class="fas fa-lock me-2"></i>
                                                <span class="ms-1">Password</span>
                                            </div>
                                            <!-- ensure id="password" present -->
                                            <input id="password" class="form-control" type="password" name="password" 
                                                placeholder="Create a Secure Password" required pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$" title="Password must be at least 6 characters, include 1 letter, 1 number, 1 special character, and no spaces">
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="col-12">
                                        <button id="submitBtn" type="submit" name="submit" class="btn btn-light w-100 py-2">
                                            <i class="fas fa-user-plus me-2"></i>Create Account
                                        </button>
                                    </div>
                                    
                                    <!-- Login Link -->
                                    <div class="col-12 text-center">
                                        <p class="text-light mb-0">
                                            Already have an account? 
                                            <a href="login.php" class="text-warning fw-bold text-decoration-none">Login here</a>
                                        </p>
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

<!-- Validation script: ensure every field has a value and email format is valid -->
<script>
(function(){
    const form = document.getElementById('regForm');
    if(!form) return;

    const fields = [
        {id: 'name',   msg: 'Please enter your full name.'},
        {id: 'email',  msg: 'Please enter a valid email address.'},
        {id: 'contact',msg: 'Please enter a valid contact number.'},
        {id: 'districtid', msg: 'Please select your district.'},
        {id: 'location', msg: 'Please select your location.'},
        {id: 'username', msg: 'Please choose a username.'},
        {id: 'password', msg: 'Please create a secure password.'}
    ];

    function clearError(el){
        el.classList.remove('is-invalid');
        const grp = el.closest('.input-group') || el.parentNode;
        const fb = grp.querySelector('.invalid-feedback');
        if(fb) fb.remove();
    }
    function showError(el, message){
        el.classList.add('is-invalid');
        const grp = el.closest('.input-group') || el.parentNode;
        let fb = grp.querySelector('.invalid-feedback');
        if(!fb){
            fb = document.createElement('div');
            fb.className = 'invalid-feedback d-block';
            fb.style.color = '#f44336';
            fb.style.fontWeight = '600';
            fb.style.marginTop = '6px';
            grp.appendChild(fb);
        }
        fb.textContent = message;
    }

    function validEmail(email){
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
    function validContact(contact){
        return /^[6-9]\d{9}$/.test(contact);
    }

    // clear errors on input/change
    fields.forEach(f => {
        const el = document.getElementById(f.id);
        if(!el) return;
        el.addEventListener('input', function(){ clearError(el); });
        el.addEventListener('change', function(){ clearError(el); });
    });

    form.addEventListener('submit', function(e){
        let ok = true;
        fields.forEach(f => {
            const el = document.getElementById(f.id);
            if(!el) { ok = false; return; }

            const tag = el.tagName ? el.tagName.toUpperCase() : '';
            let val = (el.value || '').trim();

            // For selects, treat selectedIndex>0 as valid, or fallback to option text if value is empty
            if(tag === 'SELECT'){
                if(el.selectedIndex <= 0){
                    showError(el, f.msg);
                    ok = false;
                    return;
                }
                // if selected option has empty value, use its text
                const opt = el.options[el.selectedIndex];
                if((val === '' || val === null) && opt && (opt.text || '').trim() !== ''){
                    val = opt.text.trim();
                }
            }

            if(val === ''){
                showError(el, f.msg);
                ok = false;
                return;
            }

            // additional checks
            if(f.id === 'email' && !validEmail(val)){
                showError(el, 'Email must be a valid email address.');
                ok = false;
            }
            if(f.id === 'contact' && !validContact(val)){
                showError(el, 'Contact must be a valid 10-digit mobile number starting with 6-9.');
                ok = false;
            }
            if(f.id === 'password'){
                // Ensure pattern is enforced client-side too (pattern attribute exists), but double-check here:
                const passPattern = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/;
                if(!passPattern.test(val)){
                    showError(el, 'Password must be at least 6 chars, include letters, numbers, and a special character.');
                    ok = false;
                }
            }
        });

        if(!ok){
            e.preventDefault();
            const firstInvalid = form.querySelector('.is-invalid');
            if(firstInvalid) firstInvalid.focus();
        }
    });
})();
</script>

<?php
include("footer.php");
?>