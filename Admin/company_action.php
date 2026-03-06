<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    $comname=$_POST['companyname'];
    $photo=$_FILES['companyimage']['name'];
    
    move_uploaded_file($_FILES["companyimage"]["tmp_name"], "../uploads/" . $photo);

    $sqlquery="SELECT * FROM tbl_company where companyname='$comname'";
    $result=$obj->executequery($sqlquery);
    
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='category.php'</script>";
    
    }
    else
    {
       $sqlquery1="INSERT INTO tbl_company (companyname,image) VALUES('$comname','$photo')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='company_view.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='company.php'</script>";
}
}
}
?>