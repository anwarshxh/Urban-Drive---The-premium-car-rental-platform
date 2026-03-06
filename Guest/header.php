<?php
session_start();
// Get customer name from session or database
$customerName = "Guest";
if (isset($_SESSION['customerid'])) {
    include_once("../dboperation.php");
    $obj = new dboperation();
    $sql = "SELECT customername FROM tbl_customer WHERE customerid = " . $_SESSION['customerid'];
    $result = $obj->executequery($sql); 
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $customerName = $row['customername'];
    }
}

// Get current page name for active navbar highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Urban Drive - The Premium Car Rental Platform</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
        
        <!-- Custom Active Navbar Styling -->
        <style>
        .navbar-nav .nav-link.active {
            color: #dc3545 !important;
            font-weight: 600;
        }
        .navbar-nav .nav-link:hover {
            color: #dc3545 !important;
        }

    
        .brand-logo {
            width: 140px;
            height: 120px;

            object-fit: cover;
           
            
        }
        @media (max-width: 768px) {
            .brand-logo {
                width: 72px;
                height: 72px;
            }
        }
        @media (max-width: 576px) {
            .brand-logo {
                width: 56px;
                height: 56px;
            }
        }
        </style>
    </head>

    <body>

        <!-- Spinner Start -->
        <!-- <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div> -->
        <!-- Spinner End -->

        <!-- Topbar Start -->
        <div class="container-fluid topbar bg-secondary d-none d-xl-block w-100">
            <div class="container">
                <div class="row gx-0 align-items-center" style="height: 45px;">
                    <div class="col-lg-6 text-center text-lg-start mb-lg-0">
                        <div class="d-flex flex-wrap">
                            <a href="#" class="text-muted me-4"><i class="fas fa-map-marker-alt text-primary me-2"></i>Find your Location</a>
                            <a href="tel:+01234567890" class="text-muted me-4"><i class="fas fa-phone-alt text-primary me-2"></i>+91 8590746779</a>
                            <a href="mailto:example@gmail.com" class="text-muted me-0"><i class="fas fa-envelope text-primary me-2"></i>urbandriveofficial@gmail.com</a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center text-lg-end">
                        <div class="d-flex align-items-center justify-content-end">
                            <a href="#" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="btn btn-light btn-sm-square rounded-circle me-0"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar & Hero Start -->
        <div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-2 py-lg-0">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <a href="" class="navbar-brand p-0">
                       
                        <h1 class="display-6 text-primary" style="display:flex;align-items:center;margin:0;">
                            <img src="../uploads/ud_logo.png" alt="Urban Drive" class="brand-logo">
                            Urban Drive
                        </h1>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav mx-auto py-0">
                            <a href="index.php" class="nav-item nav-link <?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Home</a>
                            <a href="about.php" class="nav-item nav-link <?php echo ($currentPage == 'about.php') ? 'active' : ''; ?>">About</a>
                            <a href="services.php" class="nav-item nav-link <?php echo ($currentPage == 'services.php') ? 'active' : ''; ?>">Service</a>
                            <a href="blog.php" class="nav-item nav-link <?php echo ($currentPage == 'blog.php') ? 'active' : ''; ?>">Blog</a>
                            <a href="ourteam.php" class="nav-item nav-link <?php echo ($currentPage == 'ourteam.php') ? 'active' : ''; ?>">Our Team</a>
                            <a href="contact.php" class="nav-item nav-link <?php echo ($currentPage == 'contact.php') ? 'active' : ''; ?>">Contact us</a>
                        </div>

                        <!-- Login Button Start -->
                        <div class="d-flex align-items-center">
                            <a href="login.php" class="btn btn-primary rounded-pill px-4 py-2">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                        </div>
                        <!-- Login Button End -->
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar & Hero End -->