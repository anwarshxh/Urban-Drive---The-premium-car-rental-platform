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

// fetch current data
$sql = "SELECT * FROM tbl_customer WHERE customerid = '$customerid'";
$result = $obj->executequery($sql);
$row = mysqli_fetch_array($result);

// fallback values
$currentName     = htmlspecialchars($row['customername'] ?? '');
$currentEmail    = htmlspecialchars($row['email'] ?? '');
$currentContact  = htmlspecialchars($row['contact'] ?? '');
$currentUsername = htmlspecialchars($row['username'] ?? '');
// try common photo column names
$photoFields = ['photo','image','profilepic','customerphoto','avatar','picture'];
$currentPhoto = '';
foreach ($photoFields as $f) {
    if (!empty($row[$f])) { $currentPhoto = $row[$f]; break; }
}
$defaultAvatar = 'img/user red.jpg';
$photoUrl = $currentPhoto ? ('../uploads/' . $currentPhoto) : $defaultAvatar;

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // simple sanitization
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $username = trim($_POST['username'] ?? '');

    if ($name === '') $errors[] = "Name is required.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
    if ($contact === '') $errors[] = "Contact is required.";
    if ($username === '') $errors[] = "Username is required.";

    // handle photo upload if provided
    $newPhotoFile = '';
    if (!empty($_FILES['photo']['name'])) {
        $file = $_FILES['photo'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Error uploading the image.";
        } else {
            $allowed = ['jpg','jpeg','png','webp'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $errors[] = "Allowed image types: " . implode(', ', $allowed);
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors[] = "Image must be smaller than 2MB.";
            } else {
                $safeName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
                $newPhotoFile = time() . '_' . $safeName . '.' . $ext;
                $targetDir = realpath(__DIR__ . '/../uploads') ?: (__DIR__ . '/../uploads');
                if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
                $targetPath = rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $newPhotoFile;
                if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $errors[] = "Failed to move uploaded file.";
                    $newPhotoFile = '';
                }
            }
        }
    }

    if (empty($errors)) {
        // basic escaping for use in query (dboperation may not expose connection)
        $esc_name = addslashes($name);
        $esc_email = addslashes($email);
        $esc_contact = addslashes($contact);
        $esc_username = addslashes($username);

        $updateParts = [];
        $updateParts[] = "customername = '$esc_name'";
        $updateParts[] = "email = '$esc_email'";
        $updateParts[] = "contact = '$esc_contact'";
        $updateParts[] = "username = '$esc_username'";
        if ($newPhotoFile) {
            // set to the new filename stored in uploads
            $updateParts[] = "photo = '" . addslashes($newPhotoFile) . "'";
        }
        $sqlUpd = "UPDATE tbl_customer SET " . implode(', ', $updateParts) . " WHERE customerid = '$customerid'";
        $resUpd = $obj->executequery($sqlUpd);
        if ($resUpd) {
            $success = "Profile updated successfully.";
            // refresh displayed values
            $currentName = htmlspecialchars($name);
            $currentEmail = htmlspecialchars($email);
            $currentContact = htmlspecialchars($contact);
            $currentUsername = htmlspecialchars($username);
            if ($newPhotoFile) {
                $photoUrl = '../uploads/' . $newPhotoFile;
            }
        } else {
            $errors[] = "Failed to update profile. Try again later.";
        }
    }
}
?>

<style>
/* NEW: full-page shaded banner background (Customer/img/banner-1.jpg) */
body, html {
    height: 100%;
    background:
      linear-gradient(rgba(15,23,36,0.45), rgba(15,23,36,0.45)),
      url('img/banner-1.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: inherit;
}

/* Minimal custom styles to keep page professional */
.edit-card { max-width: 920px; margin: 40px auto; }
.avatar-preview { width:120px; height:120px; border-radius:50%; overflow:hidden; border:4px solid #f1f1f1; }
.avatar-preview img { width:100%; height:100%; object-fit:cover; display:block; }
.form-note { font-size: .9rem; color: #6c757d; }
</style>

<div class="container edit-card">
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Edit Profile</h4>
        <a href="profileview.php" class="btn btn-outline-secondary">Back to Profile</a>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-4 text-center">
          <div class="avatar-preview mb-3">
            <img id="avatarImg" src="<?php echo htmlspecialchars($photoUrl); ?>" alt="Profile">
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Change Photo</label>
            <input type="file" name="photo" id="photoInput" accept="image/*" class="form-control form-control-sm">
            <div class="form-note mt-1">PNG/JPG/WebP • max 2MB</div>
          </div>
          <div class="mt-3">
            <a href="changepassword.php" class="btn btn-outline-primary btn-sm">Change Password</a>
          </div>
        </div>

        <div class="col-md-8">
          <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">Full Name</label>
            <div class="col-sm-9">
              <input type="text" name="name" value="<?php echo $currentName; ?>" class="form-control" required>
            </div>
          </div>

          <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
              <input type="email" name="email" value="<?php echo $currentEmail; ?>" class="form-control" required>
            </div>
          </div>

          <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">Contact</label>
            <div class="col-sm-9">
              <input type="text" name="contact" value="<?php echo $currentContact; ?>" class="form-control" required>
            </div>
          </div>

          <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">Username</label>
            <div class="col-sm-9">
              <input type="text" name="username" value="<?php echo $currentUsername; ?>" class="form-control" required>
            </div>
          </div>

          <div class="mt-4 d-flex">
            <button type="submit" class="btn btn-primary me-2">Save Changes</button>
            <a href="profileview.php" class="btn btn-outline-secondary">Cancel</a>
          </div>
        </div>
      </form>

    </div>
  </div>
</div>

<script>
// preview selected image
document.getElementById('photoInput')?.addEventListener('change', function(e){
    const file = this.files && this.files[0];
    if (!file) return;
    if (!file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = function(ev){ document.getElementById('avatarImg').src = ev.target.result; };
    reader.readAsDataURL(file);
});
</script>

<?php include("cfooter.php"); ?>
