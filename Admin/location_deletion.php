<?php
include("../dboperation.php");
$obj=new dboperation();

  $did=$_GET["locationid"];
  $sql="delete from tbl_location where locationid=$did";
  $res=$obj->executequery($sql);
 
  
  echo "<script>alert('Deleted Successfully!!');window.location='location_view.php'</script>";

?>