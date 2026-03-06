<?php
session_start();
include_once("../dboperation.php");

// Check if user is logged in
if (!isset($_SESSION['customerid'])) {
    header("Location: ../Guest/login.php");
    exit();
}

$obj = new dboperation();
$customerid = $_SESSION['customerid'];

if (isset($_POST['update_vehicle'])) {
    $vehicleid = $_POST['vehicleid'];
    $companyid = $_POST['companyid'];
    $modelid = $_POST['modelid'];
    $vehiclename = $_POST['vehicle'];
    $transmission = $_POST['transmission'];
    $seat = $_POST['seat'];
    $model_year = $_POST['model_year'];
    $per_day_amount = $_POST['per_day_amount'];
    $per_km_amount = $_POST['per_km_amount'];
    $fuel_type = $_POST['fuel_type'];
    $regno = $_POST['regno'];
    $rc_number = $_POST['rc_number'];
    
    // Verify the vehicle belongs to the logged-in customer
    $checkSql = "SELECT image1, image2 FROM tbl_vehicle WHERE vehicleid = '$vehicleid' AND customerid = '$customerid'";
    $checkResult = $obj->executequery($checkSql);
    
    if (mysqli_num_rows($checkResult) == 0) {
        echo "<script>alert('Unauthorized access or vehicle not found');window.location='myvehicle.php'</script>";
        exit();
    }
    
    $currentVehicle = mysqli_fetch_array($checkResult);
    $image1 = $currentVehicle['image1']; // Keep existing image by default
    $image2 = $currentVehicle['image2']; // Keep existing image by default
    
    // Handle image1 upload
    if (isset($_FILES['image1']) && $_FILES['image1']['error'] == 0) {
        $image1_name = $_FILES['image1']['name'];
        $image1_tmp = $_FILES['image1']['tmp_name'];
        $image1_ext = pathinfo($image1_name, PATHINFO_EXTENSION);
        $image1 = time() . '_1.' . $image1_ext;
        
        if (move_uploaded_file($image1_tmp, '../uploads/' . $image1)) {
            // Successfully uploaded
        } else {
            echo "<script>alert('Error uploading image 1');window.location='editmyvehicle.php?vehicleid=$vehicleid'</script>";
            exit();
        }
    }
    
    // Handle image2 upload
    if (isset($_FILES['image2']) && $_FILES['image2']['error'] == 0) {
        $image2_name = $_FILES['image2']['name'];
        $image2_tmp = $_FILES['image2']['tmp_name'];
        $image2_ext = pathinfo($image2_name, PATHINFO_EXTENSION);
        $image2 = time() . '_2.' . $image2_ext;
        
        if (move_uploaded_file($image2_tmp, '../uploads/' . $image2)) {
            // Successfully uploaded
        } else {
            echo "<script>alert('Error uploading image 2');window.location='editmyvehicle.php?vehicleid=$vehicleid'</script>";
            exit();
        }
    }
    
    // Update vehicle in database
    $updateSql = "UPDATE tbl_vehicle SET 
                  modelid = '$modelid',
                  vehiclename = '$vehiclename',
                  transmission = '$transmission',
                  seat = '$seat',
                  year = '$model_year',
                  perdayamount = '$per_day_amount',
                  perkm = '$per_km_amount',
                  fueltype = '$fuel_type',
                  regno = '$regno',
                  rcnumber = '$rc_number',
                  image1 = '$image1',
                  image2 = '$image2'
                  WHERE vehicleid = '$vehicleid' AND customerid = '$customerid'";
    
    $result = $obj->executequery($updateSql);
    
    if ($result) {
        echo "<script>alert('Vehicle updated successfully!');window.location='myvehicle.php'</script>";
    } else {
        echo "<script>alert('Error updating vehicle. Please try again.');window.location='editmyvehicle.php?vehicleid=$vehicleid'</script>";
    }
} else {
    echo "<script>alert('Invalid request');window.location='myvehicle.php'</script>";
}
?>