<?php
include_once("../dboperation.php");
$obj = new dboperation();
$comname = $_GET['vehicleid'];
$sqlquery = "update tbl_vehicle set status='accepted' where vehicleid=$comname";
$result = $obj->executequery($sqlquery);

if ($result == 1) {
    echo "<script>alert('Accepted Successfully');window.location='viewvehicle.php'</script>";
} else {
    echo "<script>alert('Failed');window.location='viewvehicle.php'</script>";
}
?>