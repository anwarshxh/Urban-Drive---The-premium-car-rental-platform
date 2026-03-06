<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    $modelname=$_POST['modelname'];
    $companyid=$_POST['companyid'];
  
    $sqlquery="SELECT * FROM tbl_model where modelname='$modelname' and companyid='$companyid'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='model.php'</script>";
    
    }
    else
    {
       $sqlquery1="INSERT INTO tbl_model (modelname,companyid) VALUES('$modelname','$companyid')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='model.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='model.php'</script>";
}
}
}
?>