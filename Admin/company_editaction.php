<?php
include_once("../dboperation.php");
$obj=new dboperation();
if (isset($_POST['submit']))
{
    $id=$_POST['Company_id'];
    $companyname=$_POST['companyname'];
    $companyimage=$_FILES["companyimage"]["name"];
    move_uploaded_file($_FILES["companyimage"]["tmp_name"], "../Uploads/".$companyimage);
    if($companyimage=='')
    {
    $sql1="UPDATE tbl_company set companyname='$companyname' where companyid=$id";
    $result=$obj->executequery($sql1);
    }
    else{
    $sql="UPDATE tbl_company set companyname='$companyname', image='$companyimage' where companyid=$id";
    $result=$obj->executequery($sql);
    }
    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='company_view.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='company_view.php' </script>";
    }
}
?>