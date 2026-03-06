<?php
include("cheader.php");
include_once("../dboperation.php");
$obj = new dboperation();
$sql = "select * from tbl_vehicle";
$result = $obj->executequery($sql); 
?>
<!-- Carousel Start -->
<div class="header-carousel">
    <div id="carouselId" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <!-- Indicators -->
        <ol class="carousel-indicators">
            <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
        </ol>

        <!-- Carousel Items -->
        <div class="carousel-inner">

            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img src="img/carousel-2.jpg" class="d-block w-100" alt="Luxury Cars">
                <div class="carousel-caption d-flex flex-column align-items-start justify-content-center h-100"
                    style="background: linear-gradient(90deg, rgba(0,0,0,0.6) 40%, rgba(0,0,0,0)); padding: 3rem;">
                    <h1 class="display-2 fw-bold text-warning mb-3 animate__animated animate__fadeInDown">Welcome to
                        Urban Drive</h1>
                    <p class="lead fs-4 text-white mb-4 animate__animated animate__fadeInLeft">Premium cars, seamless
                        booking, and unforgettable journeys—experience car rental the luxury way.</p>
                    <a href="allvehicle.php"
                        class="btn btn-warning btn-lg fw-bold shadow-lg animate__animated animate__fadeInUp">Book
                        Now</a>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <img src="img/carousel-1.jpg" class="d-block w-100" alt="Luxury Ride">
                <div class="carousel-caption d-flex flex-column align-items-start justify-content-center h-100"
                    style="background: linear-gradient(90deg, rgba(0,0,0,0.6) 40%, rgba(0,0,0,0)); padding: 3rem;">
                    <h1 class="display-3 fw-bold text-white mb-3 animate__animated animate__fadeInDown">Your Journey,
                        Our Passion</h1>
                    <p class="lead fs-4 text-white mb-4 animate__animated animate__fadeInRight">Choose from a wide fleet
                        of luxury cars. Perfect for business, travel, or leisure.</p>
                    <a href="allvehicle.php"
                        class="btn btn-outline-light btn-lg fw-bold shadow-lg animate__animated animate__fadeInUp">Explore
                        Cars</a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Carousel End -->
<br><br>

<!-- Car categories Start -->
<div class="container-fluid categories pb-5">
    <div class="container pb-5">
         <div class="d-flex flex-column align-items-center pb-5 wow fadeInUp" data-wow-delay="0.1s"
            style="max-width: 800px; margin: 0 auto;">
            <h1 class="display-5 text-capitalize mb-3 text-center">All <span class="text-primary">Vehicles</span></h1>
            <a href="companyview.php" class="btn btn-outline-primary mt-2">
                <i class="fas fa-search me-2"></i>Filter Cars
            </a>
        </div>
        <div class="row" data-wow-delay="0.1s">
            <?php
            if (mysqli_num_rows($result) == 0) {
                echo "No Vehicle Found";
            } else {
                while ($row = mysqli_fetch_array($result)) {
                    ?>
                    <div class="col-md-4">
                        <div class="categories-item p-4">
                            <div class="categories-item-inner">
                                <div class="categories-img rounded-top">
                                    <a href="singleview.php?vehicleid=<?php echo $row['vehicleid']; ?>"><img
                                            src="../uploads/<?php echo $row['image1']; ?>" class="img-fluid w-100 rounded-top"
                                            style="height:200px;width:100%;object-fit:cover;display:block;" alt="car"></a>
                                </div>
                                <div class="categories-content rounded-bottom p-4">
                                    <h4><?php echo $row['vehiclename']; ?></h4>
                                    <div class="categories-review mb-4">
                                        <div class="me-3">4.5 Review</div>
                                        <div class="d-flex justify-content-center text-secondary">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star text-body"></i>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <h4 class="bg-white text-primary rounded-pill py-2 px-4 mb-0">&#8377;
                                            <?php echo $row['perdayamount']; ?>/Day
                                        </h4>
                                    </div>
                                    <div class="row gy-2 gx-0 text-center mb-2">
                                        <div class="col-6 border-end border-white">
                                            <i class="fa fa-users text-dark"></i> <span class="text-body ms-1">
                                                <?php echo isset($row['seat']) ? htmlspecialchars($row['seat']) : '--'; ?> Seat
                                            </span>
                                        </div>
                                        <div class="col-6">
                                            <i class="fa fa-cogs text-dark"></i> <span class="text-body ms-1">
                                                <?php echo isset($row['transmission']) ? htmlspecialchars($row['transmission']) : '--'; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row gy-2 gx-0 text-center mb-4">
                                        <div class="col-6 border-end border-white">
                                            <i class="fa fa-gas-pump text-dark"></i> <span class="text-body ms-1">
                                                <?php echo isset($row['fueltype']) ? htmlspecialchars($row['fueltype']) : '--'; ?>
                                            </span>
                                        </div>
                                        <div class="col-6">
                                            <i class="fa fa-car text-dark"></i> <span class="text-body ms-1">
                                                <?php echo isset($row['year']) ? htmlspecialchars($row['year']) : '--'; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <a href="singleview.php?vehicleid=<?php echo $row['vehicleid']; ?>"
                                        class="btn btn-primary rounded-pill d-flex justify-content-center py-3">Book
                                        Now</a>
                                </div>
                            </div>
                        </div>
                        <br>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</div>
<!-- Car categories End -->



<!-- Minimal & Modern Rent Your Car CTA Start -->
<style>
    .rent-minimal-section {
        background: linear-gradient(120deg, #f8fafc 60%, #e3f0ff 100%);
        border-radius: 2rem;
        margin: 3rem 0;
        box-shadow: 0 4px 32px rgba(0, 0, 0, 0.07);
        overflow: hidden;
        min-height: 320px;
        display: flex;
        align-items: stretch;
        animation: fadeInUp 1s;
    }

    .rent-minimal-illustration {
        background: url('img/car-2.png') center/contain no-repeat;
        min-height: 260px;
        min-width: 320px;
        flex: 1 1 320px;
        transition: transform 0.3s;
    }

    .rent-minimal-illustration:hover {
        transform: scale(1.04) rotate(-2deg);
    }

    .rent-minimal-content {
        flex: 2 1 400px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 2.5rem 2rem;
        background: rgba(255, 255, 255, 0.95);
    }

    .rent-minimal-content h2 {
        color: #0d6efd;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: 0.5px;
    }

    .rent-minimal-content h1 {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 1.2rem;
        color: #222;
    }

    .rent-minimal-steps {
        display: flex;
        gap: 2rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .rent-minimal-step {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        font-size: 1.08rem;
        color: #555;
        font-weight: 500;
        background: #f1f7ff;
        border-radius: 1.2rem;
        padding: 0.5rem 1.1rem;
        box-shadow: 0 2px 8px #e3f0ff55;
        transition: background 0.2s;
    }

    .rent-minimal-step i {
        color: #0d6efd;
        font-size: 1.2rem;
    }

    .rent-minimal-step:hover {
        background: #e3f0ff;
    }

    .rent-minimal-content .btn {
        margin-top: 1rem;
        font-size: 1.15rem;
        padding: 0.8rem 2.5rem;
        border-radius: 2rem;
        font-weight: 700;
        box-shadow: 0 2px 12px #0d6efd22;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
    }

    .rent-minimal-content .btn-primary:hover {
        background: #0056b3;
        color: #fff;
        box-shadow: 0 4px 24px #0d6efd44;
    }

    @media (max-width: 991px) {
        .rent-minimal-section {
            flex-direction: column;
        }

        .rent-minimal-illustration {
            min-width: 100%;
            min-height: 180px;
        }

        .rent-minimal-content {
            padding: 2rem 1rem;
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }
</style>
<div class="container rent-minimal-section">
    <div class="rent-minimal-illustration"></div>
    <div class="rent-minimal-content">
        <h2>Share & Earn</h2>
        <h1>List Your Car on Urban Drive</h1>
        <div class="rent-minimal-steps">
            <div class="rent-minimal-step"><i class="fa fa-upload"></i>1. Register your car</div>
            <div class="rent-minimal-step"><i class="fa fa-calendar-check"></i>2. Set your schedule</div>
            <div class="rent-minimal-step"><i class="fa fa-wallet"></i>3. Start earning</div>
        </div>
        <a href="vehicle_registration.php" class="btn btn-primary btn-lg"><i class="fa fa-plus-circle me-2"></i>Register
            Now</a>
    </div>
</div>
<!-- Minimal & Modern Rent Your Car CTA End -->

<!-- Features Start -->
<div class="container-fluid feature py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Why <span class="text-primary">Choose Urban Drive?</span></h1>
            <p class="mb-0">Experience the next level of car rental with Urban Drive. Enjoy a premium fleet, transparent
                pricing, and hassle-free booking—all backed by our commitment to your comfort, safety, and satisfaction.
                Your journey starts here.</p>
        </div>
        <div class="row g-4 align-items-center">
            <div class="col-xl-4">
                <div class="row gy-4 gx-0">
                    <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <span class="fa fa-trophy fa-2x"></span>
                            </div>
                            <div class="ms-4">
                                <h5 class="mb-3">Premium Fleet Selection</h5>
                                <p class="mb-0">Choose from a wide range of the latest, well-maintained vehicles to suit
                                    every journey and style.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <span class="fa fa-road fa-2x"></span>
                            </div>
                            <div class="ms-4">
                                <h5 class="mb-3">24/7 Customer Support</h5>
                                <p class="mb-0">Our dedicated team is always available to assist you, ensuring a smooth
                                    and worry-free rental experience.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                <img src="img/features-img.png" class="img-fluid w-100" style="object-fit: cover;" alt="Img">
            </div>
            <div class="col-xl-4">
                <div class="row gy-4 gx-0">
                    <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="feature-item justify-content-end">
                            <div class="text-end me-4">
                                <h5 class="mb-3">Transparent Pricing</h5>
                                <p class="mb-0">Enjoy clear, upfront pricing with no hidden fees—what you see is what
                                    you pay, always.</p>
                            </div>
                            <div class="feature-icon">
                                <span class="fa fa-tag fa-2x"></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="feature-item justify-content-end">
                            <div class="text-end me-4">
                                <h5 class="mb-3">Free Pick-Up & Drop-Off</h5>
                                <p class="mb-0">Benefit from complimentary pick-up and drop-off services for maximum
                                    convenience at your location.</p>
                            </div>
                            <div class="feature-icon">
                                <span class="fa fa-map-pin fa-2x"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Features End -->

<!-- About Start -->
<div class="container-fluid overflow-hidden about py-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item">
                    <div class="pb-5">
                        <h1 class="display-5 text-capitalize">About <span class="text-primary">Urban Drive</span></h1>
                        <p class="mb-0">Urban Drive is dedicated to redefining your car rental experience. With a focus
                            on quality, convenience, and customer satisfaction, we provide a premium fleet and seamless
                            service for every journey—business or leisure.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="about-item-inner border p-4">
                                <div class="about-icon mb-4">
                                    <img src="img/about-icon-1.png" class="img-fluid w-50 h-50" alt="Icon">
                                </div>
                                <h5 class="mb-3">Our Vision</h5>
                                <p class="mb-0">To be the most trusted and innovative car rental platform, empowering
                                    every customer to travel with confidence and style.</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="about-item-inner border p-4">
                                <div class="about-icon mb-4">
                                    <img src="img/about-icon-2.png" class="img-fluid h-50 w-50" alt="Icon">
                                </div>
                                <h5 class="mb-3">Our Mission</h5>
                                <p class="mb-0">To deliver exceptional value and service by offering a diverse fleet,
                                    transparent pricing, and a customer-first approach at every step.</p>
                            </div>
                        </div>
                    </div>
                    <p class="text-item my-4">“Urban Drive made my trip effortless and enjoyable. The booking was
                        simple, the car was spotless, and the support team was fantastic. Highly recommended!”</p>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="text-center rounded bg-secondary p-4">
                                <h1 class="display-6 text-white">17</h1>
                                <h5 class="text-light mb-0">Years Of Experience</h5>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="rounded">
                                <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Automates car
                                    rentals</p>
                                <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Includes three user
                                    roles</p>
                                <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Simple online
                                    booking</p>
                                <p class="mb-0"><i class="fa fa-check-circle text-primary me-1"></i> Fast and
                                    transparent service</p>
                            </div>
                        </div>
                        <div class="col-lg-5 d-flex align-items-center">
                            <a href="about.php" class="btn btn-primary rounded py-3 px-5">More About Us</a>
                        </div>
                        <div class="col-lg-7">
                            <div class="d-flex align-items-center">
                                <img src="../uploads/anwarsha.jpg" class="img-fluid rounded-circle border border-4 border-secondary"
                                    style="width: 80px; height: 80px; object-fit: cover;" loading="lazy" alt="Anwarsha N S">
                                <div class="ms-4">
                                    <h4>Anwarsha N S</h4>
                                    <p class="mb-0">Urban Drive Founder</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                <div class="about-img">
                    <div class="img-1 mb-3">
                        <img src="img/about-img.jpg" class="img-fluid rounded w-100" style="max-height:420px; object-fit:cover;" alt="About image 1" loading="lazy">
                    </div>
                    <div class="img-2">
                        <img src="img/about-img-1.jpg" class="img-fluid rounded w-100" style="max-height:220px; object-fit:cover;" alt="About image 2" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Services Start -->
<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Our <span class="text-primary">Services</span></h1>
            <p class="mb-0">Urban Drive delivers reliable, high‑quality mobility solutions tailored for corporate and
                private clients. We focus on punctuality, vehicle condition, and a seamless customer experience.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item p-4 h-100">
                    <div class="service-icon mb-4">
                        <i class="fa fa-plane-departure fa-2x"></i>
                    </div>
                    <h5 class="mb-3">Airport Transfers</h5>
                    <p class="mb-0">Timely meet‑and‑greet service with flight monitoring, professional drivers, and
                        comfortable vehicles to and from airports.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item p-4 h-100">
                    <div class="service-icon mb-4">
                        <i class="fa fa-user-tie fa-2x"></i>
                    </div>
                    <h5 class="mb-3">Executive Chauffeur</h5>
                    <p class="mb-0">Discreet, trained chauffeurs for corporate travel, events, and VIP transfers —
                        punctual, courteous, and safety‑minded.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item p-4 h-100">
                    <div class="service-icon mb-4">
                        <i class="fa fa-briefcase fa-2x"></i>
                    </div>
                    <h5 class="mb-3">Corporate Leasing</h5>
                    <p class="mb-0">Flexible corporate contracts with consolidated billing, fleet prioritization, and
                        tailored packages to suit business needs.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item p-4 h-100">
                    <div class="service-icon mb-4">
                        <i class="fa fa-tools fa-2x"></i>
                    </div>
                    <h5 class="mb-3">Fleet Management</h5>
                    <p class="mb-0">Comprehensive fleet oversight including maintenance scheduling, vehicle rotation,
                        and reporting to maximize uptime.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item p-4 h-100">
                    <div class="service-icon mb-4">
                        <i class="fa fa-shield-alt fa-2x"></i>
                    </div>
                    <h5 class="mb-3">Insurance & Roadside Assistance</h5>
                    <p class="mb-0">All rentals include configurable insurance options and 24/7 roadside assistance for
                        peace of mind on every trip.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item p-4 h-100">
                    <div class="service-icon mb-4">
                        <i class="fa fa-truck-moving fa-2x"></i>
                    </div>
                    <h5 class="mb-3">Delivery & Collection</h5>
                    <p class="mb-0">Contactless vehicle delivery and collection at your preferred location, scheduled to
                        suit your itinerary and convenience.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Services End -->



<!-- Car Steps Start -->
<div class="container-fluid steps py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 900px;">
            <h1 class="display-5 text-capitalize text-white mb-3">How <span class="text-primary">It Works</span></h1>
            <p class="mb-0 text-white">Renting with Urban Drive is simple and secure. Follow these four easy steps to
                get on the road.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="steps-item p-4 mb-4 position-relative">
                    <h4>Create Account</h4>
                    <p class="mb-0">Sign up or log in to your Urban Drive account to manage bookings and payments.</p>
                    <div class="setps-number">01.</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="steps-item p-4 mb-4 position-relative">
                    <h4>Browse Fleet</h4>
                    <p class="mb-0">Explore our curated selection of vehicles, filter by location, company, or features.
                    </p>
                    <div class="setps-number">02.</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="steps-item p-4 mb-4 position-relative">
                    <h4>Book &amp; Pay</h4>
                    <p class="mb-0">Choose your dates, add extras if needed, and complete a secure payment to confirm.
                    </p>
                    <div class="setps-number">03.</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="steps-item p-4 mb-4 position-relative">
                    <h4>Pick Up &amp; Drive</h4>
                    <p class="mb-0">Collect the car at the selected location or request delivery, then enjoy your trip.
                    </p>
                    <div class="setps-number">04.</div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Car Steps End -->

<!-- Blog Start -->
<div class="container-fluid blog py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Urban Drive <span class="text-primary">Blog & News</span></h1>
            <p class="mb-0">Helpful articles, tips and updates from Urban Drive — from vehicle guides to travel tips and
                announced features. Stay informed and get more from your journeys.</p>
        </div>
        <div class="row g-4">
            <!-- Blog post 1 -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <article class="card h-100 border-0 shadow-sm blog-item">
                    <a href="blogall.php?postid=1" class="d-block">
                        <img src="img/blog-1.jpg" class="card-img-top rounded-top"
                            alt="How to prepare for a long drive">
                    </a>
                    <div class="card-body">
                        <div class="small text-muted mb-2">Apr 12, 2025 &middot; By Admin</div>
                        <h5 class="card-title"><a href="blogall.php?postid=1"
                                class="stretched-link text-decoration-none text-dark">How to Prepare for a Long
                                Drive</a></h5>
                        <p class="card-text text-muted">Practical checklist and tips to ensure your car and itinerary
                            are ready for long-distance travel — safety, comfort and savings.</p>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="blogall.php?postid=1" class="text-primary fw-bold">Read More <i
                                class="fa fa-arrow-right ms-1"></i></a>
                    </div>
                </article>
            </div>

            <!-- Blog post 2 -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <article class="card h-100 border-0 shadow-sm blog-item">
                    <a href="blogall.php?postid=2" class="d-block">
                        <img src="img/blog-2.jpg" class="card-img-top rounded-top"
                            alt="Choosing the right car for business travel">
                    </a>
                    <div class="card-body">
                        <div class="small text-muted mb-2">Mar 28, 2025 &middot; By Urban Drive Team</div>
                        <h5 class="card-title"><a href="blogall.php?postid=2"
                                class="stretched-link text-decoration-none text-dark">Choosing the Right Car for
                                Business Travel</a></h5>
                        <p class="card-text text-muted">A quick guide to selecting the ideal vehicle for meetings and
                            corporate trips — balance comfort, image and cost.</p>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="blogall.php?postid=2" class="text-primary fw-bold">Read More <i
                                class="fa fa-arrow-right ms-1"></i></a>
                    </div>
                </article>
            </div>

            <!-- Blog post 3 -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <article class="card h-100 border-0 shadow-sm blog-item">
                    <a href="blogall.php?postid=3" class="d-block">
                        <img src="img/blog-3.jpg" class="card-img-top rounded-top"
                            alt="Documents required for car rental">
                    </a>
                    <div class="card-body">
                        <div class="small text-muted mb-2">Feb 10, 2025 &middot; By Support</div>
                        <h5 class="card-title"><a href="blogall.php?postid=3"
                                class="stretched-link text-decoration-none text-dark">Documents Required for Car
                                Rental</a></h5>
                        <p class="card-text text-muted">Everything you need to know about IDs, licenses and insurance
                            options to make your pickup smooth and fast.</p>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="blogall.php?postid=3" class="text-primary fw-bold">Read More <i
                                class="fa fa-arrow-right ms-1"></i></a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</div>
<!-- Blog End -->

<!-- Team Start -->
<div class="container-fluid team pb-5">
    <div class="container pb-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Support &amp; <span class="text-primary">Operations Team</span>
            </h1>
            <p class="mb-0">Meet the Urban Drive team dedicated to fleet excellence, seamless bookings and 24/7
                customer support to ensure every trip is smooth and memorable.</p>
        </div>
        <div class="row g-4">
            
           
            <style>
                .team-compact .team-item { padding: .75rem 0.75rem 1rem; }
                /* restored original ratio: taller images like earlier design */
                .team-compact .team-img { height:300px; overflow:hidden; border-radius: .375rem; }
                .team-compact .team-img img { width:100%; height:100%; object-fit:cover; display:block; }
                .team-compact .team-content h4 { font-size:1.05rem; margin-bottom:.25rem; }
                .team-compact .team-content p.small { font-size:.85rem; }
                .team-compact .team-icon .btn { width:34px; height:34px; line-height:34px; }
                @media (max-width:767px) { .team-compact .team-img { height:180px; } }
            </style>

            <div class="row justify-content-center w-100 g-4 team-compact">
                <div class="col-10 col-sm-6 col-md-4 col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item p-3 pt-0 h-80 border-0 shadow-sm">
                        <div class="team-img">
                            <img src="../uploads/anwarsha.jpg" class="img-fluid rounded w-100" alt="Anwarsha N S - Founder" loading="lazy">
                        </div>
                        <div class="team-content pt-3">
                            <h4>Anwarsha N S</h4>
                            <p>Founder &amp; CEO</p>
                            <p class="small text-muted">Visionary behind Urban Drive leads overall strategy, key partnerships and product direction.</p>
                            <div class="team-icon d-flex justify-content-center mt-2">
                                <a class="btn btn-square btn-light rounded-circle mx-1" href="mailto:anwarshans007@gmail.com"><i class="fa fa-envelope"></i></a>
                                <a class="btn btn-square btn-light rounded-circle mx-1" href="https://www.linkedin.com/in/anwarshans"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-10 col-sm-6 col-md-4 col-lg-3 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item p-3 pt-0 h-80 border-0 shadow-sm">
                        <div class="team-img">
                            <img src="../uploads/alenss.jpeg" class="img-fluid rounded w-100" alt="Alen mathews - Operations Manager" loading="lazy">
                        </div>
                        <div class="team-content pt-3">
                            <h4>Alen Mathews Santhish</h4>
                            <p>Operations Manager</p>
                            <p class="small text-muted">Manages fleet operations, maintenance and quality control to keep vehicles ready and reliable.</p>
                            <div class="team-icon d-flex justify-content-center mt-2">
                                <a class="btn btn-square btn-light rounded-circle mx-1" href="tel:+91859064810"><i class="fa fa-phone"></i></a>
                                <a class="btn btn-square btn-light rounded-circle mx-1" href="mailto:alenmathewssanthish@gmail.com"><i class="fa fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
         </div>
     </div>
 </div>
 <!-- Team End -->


<?php
include("cfooter.php");
?>