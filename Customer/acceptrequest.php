<?php
include_once('../dboperation.php');
$obj=new dboperation();
$requestid=$_GET['id'];
$sql="update tbl_request set status='Accepted' where requestid='$requestid'";
$result=$obj->executequery($sql);
if($result==1)
{
    echo "<script>alert('Request Approved!!');window.location='requestview.php'</script>";
}
else
{
    echo "<script>alert('Request Approval Failed!!');window.location='requestview.php'</script>";
}
?>