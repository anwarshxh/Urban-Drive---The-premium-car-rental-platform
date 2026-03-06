<?php
include('../dboperation.php');
$obj = new dboperation();
$user_name = $_POST['username'];
$user_pass = $_POST['new_pass'];

$query = "UPDATE tbl_customer SET password='$user_pass' WHERE username='$user_name'";

echo $query;
$result = $obj->executequery($query);
if ($result == 1) {
    ?>
    <script>
        alert("Password changed");
        window.location = "./profileview.php";
    </script>
    <?php
} else {
    ?>
    <script>
        alert("Failed to changed password");
        window.location = "./forgotpassword.php";
    </script>
    <?php
}