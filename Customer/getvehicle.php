<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();
$customerid = $_SESSION['customerid'];
$searchInput = $_POST['searchInput'];
$companyid = $_POST['companyid'];

$sql = "select * from tbl_vehicle v
       join tbl_model m on v.modelid=m.modelid
       join tbl_company c on m.companyid=c.companyid
       where c.companyid='$companyid' and v.status='accepted' and v.customerid!='$customerid' and (v.vehiclename like '%$searchInput%' or m.modelname like '%$searchInput%')";
$result = $obj->executequery($sql);
if (mysqli_num_rows($result) == 0) {
    echo "No Vehicle Found";
} else {
    while ($row = mysqli_fetch_array($result)) {
        ?>

        <div class="col-md-4">
            <div class="categories-item p-4">
                <div class="categories-item-inner">
                    <div class="categories-img rounded-top">
                        <img src="../uploads/<?php echo $row['image1']; ?>" class="img-fluid w-100 rounded-top"
                            style="height:200px;width:100%;object-fit:cover;display:block;" alt="car">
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
                                <?php echo $row['perdayamount']; ?>/Day</h4>
                        </div>
                        <div class="row gy-2 gx-0 text-center mb-4">
                            <div class="col-4 border-end border-white">
                                <i class="fa fa-users text-dark"></i> <span class="text-body ms-1">4 Seat</span>
                            </div>
                            <div class="col-4 border-end border-white">
                                <i class="fa fa-car text-dark"></i> <span class="text-body ms-1">AT/MT</span>
                            </div>
                            <div class="col-4">
                                <i class="fa fa-gas-pump text-dark"></i> <span class="text-body ms-1">Petrol</span>
                            </div>
                            <div class="col-4 border-end border-white">
                                <i class="fa fa-car text-dark"></i> <span class="text-body ms-1">2015</span>
                            </div>
                            <div class="col-4 border-end border-white">
                                <i class="fa fa-cogs text-dark"></i> <span class="text-body ms-1">AUTO</span>
                            </div>
                            <div class="col-4">
                                <i class="fa fa-road text-dark"></i> <span class="text-body ms-1">27K</span>
                            </div>
                        </div>
                        <a href="singleview.php?vehicleid=<?php echo $row['vehicleid']; ?>"
                            class="btn btn-primary rounded-pill d-flex justify-content-center py-3">Book
                            Now</a>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
?>