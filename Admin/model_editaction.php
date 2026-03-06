<?php
include_once("../dboperation.php");
$obj=new dboperation();
if (isset($_POST['submit']))
{
    $id=$_POST['modelid'];
    $model_name=$_POST['modelname'];
    $sql1="UPDATE tbl_model set modelname='$model_name' where modelid=$id";
    $result=$obj->executequery($sql1);
    }
    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='model_view.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='model_view.php' </script>";
    }
?>