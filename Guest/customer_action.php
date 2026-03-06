<?php
include_once("../dboperation.php");
$obj = new dboperation();
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $location = $_POST['location'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $date = date('Y-m-d');
    $sqlquery = "SELECT * FROM tbl_customer where username='$username'";
    $result = $obj->executequery($sqlquery);
    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Already Exist!!');window.location='customer_registration.php'</script>";
    } else {
        // Check if the email already exists
        $sqlquery2 = "SELECT * FROM tbl_customer where email='$email'";
        $result2 = $obj->executequery($sqlquery2);

        $rows = mysqli_num_rows($result2);
        if ($rows > 0) {
            echo "<script>alert('Already Exist!!');window.location='category.php'</script>";

        } else {
            $sqlquery1 = "INSERT INTO tbl_customer (customername,email,contact,locationid,regdate,username,password) VALUES('$name','$email','$contact','$location','$date','$username','$password')";
            $result1 = $obj->executequery($sqlquery1);
            
            $bodyContent = "Dear $name,

🚗 Welcome to Urban Drive - Your Premium Car Rental Experience!

Congratulations! Your registration with Urban Drive has been successfully completed.

✅ Your Account Details:
Username: $username
Email: $email
Registration Date: $date

🌟 What's Next?
• Browse our premium fleet of luxury vehicles
• Book your preferred car with instant confirmation
• Enjoy transparent pricing with no hidden fees
• Experience our 24/7 customer support

🚙 Why Choose Urban Drive?
• Wide selection of well-maintained vehicles
• Competitive rates and flexible booking options
• Free pick-up and drop-off services
• Trusted by thousands of satisfied customers

You can now log in to your account and start exploring our collection of premium cars for your next journey.

Thank you for choosing Urban Drive - Where every journey matters!

Best regards,
The Urban Drive Team

📧 Email: urbandrive@gmail.com
📞 Phone: +91 8590746779
🌐 Website: Urban Drive Car Rentals

Follow us on social media for exclusive offers and updates!";
            $mailtoaddress = $email;
            require('phpmailer.php');
            if ($result1 == 1) {
                echo "<script>alert('Registration Succesfully!!');window.location='login.php'</script>";
            } 
            else {
                echo "<script>alert('Registration Failed!!');window.location='index.php'</script>";
            }
        }
    }
}
?>