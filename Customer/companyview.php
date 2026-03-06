<?php
include("cheader.php");
include_once("../dboperation.php");
$obj=new dboperation();
$sql="select * from tbl_company";
$result=$obj->executequery($sql);
?>
 <div class="container-fluid service py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-4 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 900px;">
                    <h1 class="display-5 text-capitalize mb-2">All <span class="text-primary">Companies</span></h1>
                    <p class="mb-0 text-muted">Choose a company to view their available vehicles</p>
                </div>
                <div class="row g-4">
                <?php
                    while($row=mysqli_fetch_array($result))
                    {
                ?>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                        <a href="vehicleview.php?companyid=<?php echo $row['companyid']; ?>">
                        <div class="service-item p-4">
                            <div class="service-icon mb-4">
                                <img src="../uploads/<?php echo $row['image']; ?>" style="width: 100px; height: 100px; border-radius: 50%;">
                            </div>
                            <h5 class="mb-3"><?php echo $row['companyname']; ?></h5>
                        </div>
                        </a>
                    </div>
                    <?php
                    }
                ?>
                </div>
            </div>
        </div>
<?php
include("cfooter.php");
?>