<?php
session_start();
include_once('../dboperation.php');
$obj = new dboperation();
$date=date("Y-m-d");
$totalamount = $_POST['totalamount'];
$requestid = $_POST['requestid'];
$sql="insert into tbl_payment(requestid,amount,date) values('$requestid','$totalamount','$date')";
$result=$obj->executequery($sql);
$sql2="update tbl_request set status='Paid' where requestid='$requestid'";
$result2=$obj->executequery($sql2);
if($result==1 && $result2==1)
{
    echo "<script>alert('Payment Successful!!');window.location='cindex.php'</script>";
}
else
{
    echo "<script>alert('Payment Failed!!');window.location='payment.php?id=$requestid'</script>";
}   
?>