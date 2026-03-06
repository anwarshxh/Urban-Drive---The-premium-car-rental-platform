<?php
// session_start();
include("cheader.php");
include_once("../dboperation.php");
$obj = new dboperation();
$customerid = $_SESSION['customerid'];
$companyid = $_GET['companyid'];
$sql = "select * from tbl_vehicle v
       join tbl_model m on v.modelid=m.modelid
       join tbl_company c on m.companyid=c.companyid
       where c.companyid='$companyid' and v.status='accepted' and v.customerid!='$customerid'";
$result = $obj->executequery($sql);
?>

<script src="../jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // alert("a")
        $("#searchInput").on("keyup", function () {
            // alert("a")
            var searchInput = $(this).val();
            var companyid = $("#companyid").val();

            //   alert(searchInput)

            $.ajax({
                url: "getvehicle.php",
                method: "POST",
                data: {
                    searchInput: searchInput
                    , companyid: companyid
                },
                success: function (response) {
                    $("#Vehicle").html(response);
                },
                error: function () {
                    $("#Vehicle").html("Error occurred while getting location!");
                }
            });
        });
    });
</script>
<!-- Car categories Start -->
<div class="container-fluid categories pb-5">
    <div class="container pb-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Vehicle <span class="text-primary">Categories</span></h1>
            <p class="mb-0">Browse our verified fleet for this provider to choose the ideal vehicle for business or leisure. Use the search box to quickly find vehicles by name or model, and filter results to match seats, fuel type and availability.</p><br>
            <input type="text" class="form-control" placeholder="Search Vehicle by Vehicle Name Or Model"
                id="searchInput" style="margin-left:-250px">
            <input type="hidden" id="companyid" value="<?php echo $companyid; ?>">
        </div>
        <div class="row" data-wow-delay="0.1s" id="Vehicle">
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