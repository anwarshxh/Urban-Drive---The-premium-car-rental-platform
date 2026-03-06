<?php
include("../dboperation.php");
$obj = new dboperation();
if (isset($_GET["companyid"])) {
    $catid = $_GET["companyid"];
    $sql = "select * from tbl_company where companyid=$catid";
    $res = $obj->executequery($sql);
    $display = mysqli_fetch_array($res);
    // Store the image filenames in an array
    $imageFiles = ["../uploads/" . $display["photo"]];
    // Delete each image file from the array
    foreach ($imageFiles as $file) {
        if (file_exists($file)) {
            unlink($file);
        }
        $sql = "delete from tbl_company where companyid=$catid";
        $res = $obj->executequery($sql);
    }
    echo "<script>alert('Deleted Successfully!!'); window.location='company_view.php'</script>";
}
?>