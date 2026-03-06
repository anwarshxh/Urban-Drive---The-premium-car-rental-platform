<?php
include("cheader.php");
include_once("../dboperation.php");
$obj = new dboperation();
$sql = "select * from tbl_vehicle";
$result = $obj->executequery($sql); 
?>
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
<?php
include("cfooter.php");
?>
