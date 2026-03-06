<?php
session_start();
include_once('../dboperation.php');
$obj = new dboperation();
$customerid = $_SESSION['customerid'];
$vehicleid = $_POST['vehicleid'];
$totalamount = $_POST['totalamount'];
$startdate = $_POST['pickup_date'];
$enddate = $_POST['dropoff_date'];
$licence=$_FILES['licence']['name'];
move_uploaded_file($_FILES["licence"]["tmp_name"], "../uploads/" . $licence);
$date = date("Y-m-d");

$sql="insert into tbl_request(vehicleid,customerid,licence,startdate,enddate,requestdate,status,totalamount) values('$vehicleid','$customerid','$licence','$startdate','$enddate','$date','Requested','$totalamount')";
$result=$obj->executequery($sql);
if($result==1)
{
    echo "<script>alert('Request Sent Successfully!!');window.location='cindex.php'</script>";
}
else
{
    echo "<script>alert('Request Sending Failed!!');window.location='booknow.php?vehicleid=$vehicleid'</script>";
}
?>