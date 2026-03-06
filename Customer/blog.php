<?php
include("cheader.php");
?>
<!-- Blog Start -->
<div class="container-fluid blog py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Urban Drive <span class="text-primary">Blog & News</span></h1>
            <p class="mb-0">Helpful articles, tips and updates from Urban Drive — from vehicle guides to travel tips and
                announced features. Stay informed and get more from your journeys.</p>
            <div class="mt-3">
                <a href="blogall.php" class="btn btn-outline-primary">View All Blogs</a>
            </div>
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
<?php
include("cfooter.php");
?>