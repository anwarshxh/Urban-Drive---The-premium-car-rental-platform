<?php
include("../dboperation.php");
$obj=new dboperation();

  $did=$_GET["modelid"];
  $sql="delete from tbl_model where modelid=$did";
  $res=$obj->executequery($sql);
 
  
  echo "<script>alert('Deleted Successfully!!');window.location='model_view.php'</script>";

?>