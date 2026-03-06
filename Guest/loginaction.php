<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();
$username = $_POST["username"];
$password = $_POST["password"];


$sqlquery = "select * from tbl_adminlogin where Username='$username' and Password='$password'";
$result= $obj->executequery($sqlquery);
if (mysqli_num_rows($result) == 1) {
   $row = mysqli_fetch_array($result);
   $_SESSION["Username"] = $username;
   $_SESSION["Login_id"] = $row["Loginid"];


   header("location:..\Admin\index.php");
} else {
   $sqlquery = "select * from tbl_customer where username='$username' and Password='$password'";
$result= $obj->executequery($sqlquery);
if (mysqli_num_rows($result) == 1) {
   $row = mysqli_fetch_array($result);
   $_SESSION["Username"] = $username;
   $_SESSION["customerid"] = $row["customerid"];


   header("location:..\customer\cindex.php");
}
else
{
echo "<script>alert('Invalid Username/Password!!'); window.location='login.php'</script>";
}
         // Invalid login, display an error message
         
      }
   // }

?>