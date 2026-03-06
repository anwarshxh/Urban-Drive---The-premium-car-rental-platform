<?php
session_start();
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    $name=$_POST['modelid'];
    $vehicle=$_POST['vehicle'];
    $per_day_amount=$_POST['per_day_amount'];
    $per_km_amount=$_POST['per_km_amount'];
    $fuel_type=$_POST['fuel_type'];
    $rc_number=$_POST['rc_number'];
    $customerid=$_SESSION['customerid'];
    $seat=$_POST['seat'];
    $year=$_POST['model_year'];
    $regno=$_POST['regno'];
    $transmission=$_POST['transmission'];



    $photo=$_FILES['image1']['name'];
    move_uploaded_file($_FILES["image1"]["tmp_name"], "../uploads/" . $photo);

    $photo2=$_FILES['image2']['name'];
    move_uploaded_file($_FILES["image2"]["tmp_name"], "../uploads/" . $photo2);

    $sqlquery="SELECT * FROM tbl_vehicle where rcnumber='$rc_number'";
    $result=$obj->executequery($sqlquery);
    
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='vehicle_registration.php'</script>";
    }
    else
    {
       $sqlquery1="INSERT INTO tbl_vehicle (modelid,vehiclename,image1,image2,perdayamount,perkm,fueltype,rcnumber,customerid,seat,year,regno,transmission,status) VALUES('$name','$vehicle','$photo','$photo2','$per_day_amount','$per_km_amount','$fuel_type','$rc_number','$customerid','$seat','$year','$regno','$transmission','requested')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='vehicle_registration.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='vehicle_registration.php'</script>";
}
}
}
?>