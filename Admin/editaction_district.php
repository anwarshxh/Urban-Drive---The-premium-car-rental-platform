<?php
include_once("../dboperation.php");
$obj=new dboperation();
if (isset($_POST['submit']))
{
    $id=$_POST['districtid'];
    $district_name=$_POST['districtname'];
    $sql1="UPDATE tbl_district set districtname='$district_name' where districtid=$id";
    $result=$obj->executequery($sql1);
    }
    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='districtview.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='districtview.php' </script>";
    }
?>