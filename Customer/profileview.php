<?php


if (session_status() === PHP_SESSION_NONE) session_start();

include_once("../dboperation.php");
include_once("cheader.php");

// ensure user logged in
if (!isset($_SESSION['customerid'])) {
    header("Location: ../Guest/login.php");
    exit();
}

$customerid = intval($_SESSION['customerid']);
$obj = new dboperation();

// select only required fields
$sql = "SELECT * FROM tbl_customer c inner join tbl_location l on c.locationid = l.locationid inner join tbl_district d on l.districtid = d.districtid
        WHERE customerid = '$customerid'";
$result = $obj->executequery($sql);
$row = mysqli_fetch_array($result);

// prepare safe displays
$name    = htmlspecialchars($row['customername'] ?? '');
$email   = htmlspecialchars($row['email'] ?? '');
$contact = htmlspecialchars($row['contact'] ?? '');
$district = htmlspecialchars($row['districtname'] ?? '');
$location = htmlspecialchars($row['locationname'] ?? '');
$username = htmlspecialchars($row['username'] ?? '');

// added: detect profile image from common column names and build URL (prefer uploads/)
// NOTE: do not set a default here; only set $profileUrl when an uploaded file exists
$profileImage = '';
$possibleFields = ['photo','profilepic','image','customerphoto','picture','profile_image','avatar'];
foreach ($possibleFields as $f) {
    if (!empty($row[$f])) { $profileImage = $row[$f]; break; }
}
$profileUrl = ''; // leave empty when no uploaded image so we don't show default here
if ($profileImage) {
    $safeName = htmlspecialchars($profileImage);
    $uploadsPath = __DIR__ . '/../uploads/' . $profileImage;
    $localImgPath = __DIR__ . '/img/' . $profileImage;
    if (file_exists($uploadsPath)) {
        $profileUrl = '../uploads/' . $safeName;
    } elseif (file_exists($localImgPath)) {
        $profileUrl = 'img/' . $safeName;
    } else {
        // do not fallback to default here; leave empty
        $profileUrl = '';
    }
}

// added: if no uploaded image, use the same fallback as the navbar (from cheader.php)
if (empty($profileUrl)) {
    // $profileImgUrl is defined in cheader.php (included earlier) — use it, otherwise use local default
    $profileUrl = isset($profileImgUrl) && !empty($profileImgUrl) ? $profileImgUrl : 'img/user red.jpg';
}
?>
<style>
.profile-bg {
  /* overlay shade above the background image for contrast, using customer img/banner-1.jpg */
  background:
    linear-gradient(rgba(15,23,36,0.45), rgba(15,23,36,0.45)),
    url('img/bg-1.jpg') no-repeat center center fixed;
  background-size: cover;
  padding: 60px 0;
  min-height: 100vh;
}

/* NEW: branded back button style */
.back-btn {
  display:inline-flex;
  align-items:center;
  gap:8px;
  background: linear-gradient(90deg, #eb0d0dff, #e81818ff);
  color: #ffffff;
  border: 0;
  padding: 8px 12px;
  border-radius: 6px;
  box-shadow: 0 6px 18px rgba(6,182,212,0.12);
  transition: transform .12s ease, box-shadow .12s ease, opacity .12s ease;
  text-decoration: none;
}
.back-btn:hover, .back-btn:focus {
  transform: translateY(-2px);
  box-shadow: 0 10px 26px rgba(6,182,212,0.16);
  opacity: 0.98;
}
.profile-card {
  max-width: 820px;
  margin: 0 auto;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.08);
  overflow: hidden;
}
.profile-left {
  padding: 28px;
  text-align: center;
  border-right: 1px solid #f1f1f1;
}
.profile-right {
  padding: 28px;
}
.profile-img {
  width:110px; height:110px; object-fit:cover; border-radius:50%;
  border:4px solid #ffdede; margin-bottom:12px;
}
.label { font-weight:600; color:#333; }
.value { color:#222; margin-bottom:1rem; }
.field-row { margin-bottom: .75rem; }
.actions .btn { min-width:140px; }
@media (max-width:767px){
  .profile-card .row > div { border-right: none; }
  .profile-left { border-bottom: 1px solid #f1f1f1; }
}
</style>

<div class="profile-bg">
  <div class="container" style="max-width:820px;">
    <div class="mb-3 text-start text-md-end">
      <!-- back button: uses history.back() and falls back to cindex.php if JS disabled -->
      <a href="cindex.php" onclick="history.back(); return false;" class="back-btn" aria-label="Back">
        <i class="fa fa-arrow-left" aria-hidden="true" style="margin-left:2px;"></i>
        <span style="font-weight:600;">Back</span>
      </a>
    </div>
  </div>
  <div class="card profile-card">
    <div class="row g-0">
      <div class="col-md-4 profile-left d-flex flex-column align-items-center justify-content-center">
        <!-- show profile photo only if an uploaded image exists -->
        <?php if (!empty($profileUrl)): ?>
          <img src="<?php echo $profileUrl; ?>" alt="Profile" class="profile-img">
        <?php endif; ?>
        <h4 style="margin:8px 0;"><?php echo $name; ?></h4>
        <div class="actions mt-3">
          <a href="editprofile.php" class="btn btn-danger mb-2"><i class="fa fa-edit me-2"></i>Edit Profile</a><br>
          <a href="myvehicle.php" class="btn btn-outline-secondary mb-2"><i class="fa fa-car me-2"></i>My Vehicles</a><br>
          <a href="bookingview.php" class="btn btn-outline-secondary"><i class="fa fa-calendar-check me-2"></i>My Bookings</a>
        </div>
      </div>

      <div class="col-md-8 profile-right">
        <h5 class="mb-3">Account Information</h5>

        <div class="field-row">
          <div class="label">Name</div>
          <div class="value"><?php echo $name; ?></div>
        </div>

        <div class="field-row">
          <div class="label">Email</div>
          <div class="value"><?php echo $email; ?></div>
        </div>

        <div class="field-row">
          <div class="label">Contact</div>
          <div class="value"><?php echo $contact; ?></div>
        </div>

        <div class="field-row">
          <div class="label">District</div>
          <div class="value"><?php echo $district; ?></div>
        </div>

        <div class="field-row">
          <div class="label">Location</div>
          <div class="value"><?php echo $location; ?></div>
        </div>

        <div class="field-row">
          <div class="label">Username</div>
          <div class="value"><?php echo $username; ?></div>
        </div>

        <div class="field-row">
          <div class="label">Password</div>
          <div class="value">******** <a id="forgotLink" href="forgotpassword.php?username=<?php echo rawurlencode($username); ?>" class="ms-3">Change Password</a></div>
        </div>

      </div>
    </div>
  </div>
</div>
<?php include("cfooter.php"); ?>