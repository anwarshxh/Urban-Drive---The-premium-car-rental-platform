<?php
// session_start();
include_once('cheader.php');
include_once('../dboperation.php');
$obj = new dboperation();
$customerid = $_SESSION['customerid'];

// Fetch vehicles uploaded by this customer
$sql = "SELECT v.*, m.modelname, c.companyname FROM tbl_vehicle v
        JOIN tbl_model m ON v.modelid = m.modelid
        JOIN tbl_company c ON m.companyid = c.companyid
        WHERE v.customerid = '$customerid'";
$result = $obj->executequery($sql);
?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">My Uploaded Vehicles</h2>
        <a href="requestview.php" class="btn btn-primary">
            <i class="fas fa-list me-2"></i>View All Requests
        </a>
    </div>
    <div class="row">
        <?php
        if (mysqli_num_rows($result) == 0) {
            echo '<div class="col-12"><div class="alert alert-info">No vehicles uploaded yet.</div></div>';
        } else {
            while ($row = mysqli_fetch_array($result)) {
        ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <a href="myvehicle_singleview.php?vehicleid=<?php echo $row['vehicleid']; ?>"><img src="../uploads/<?php echo $row['image1']; ?>" class="card-img-top" style="height:220px;object-fit:cover;" alt="Vehicle Image"></a>
                <div class="card-body">
                    <h5 class="card-title mb-2"><?php echo htmlspecialchars($row['vehiclename']); ?></h5>
                    <div class="mb-2">
                        <span class="badge bg-primary me-1">Model: <?php echo htmlspecialchars($row['modelname']); ?></span>
                        <span class="badge bg-secondary">Company: <?php echo htmlspecialchars($row['companyname']); ?></span>
                    </div>
                    <div class="mb-2"><strong>Per Day:</strong> ₹<?php echo htmlspecialchars($row['perdayamount']); ?></div>
                    <div class="mb-2"><strong>Status:</strong> <?php echo ($row['status'] == 'rented') ? '<span class="text-success">Rented</span>' : '<span class="text-warning">Available</span>'; ?></div>
                    <a href="editmyvehicle.php?vehicleid=<?php echo $row['vehicleid']; ?>" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                    <a href="requestview.php?vehicleid=<?php echo $row['vehicleid']; ?>" class="btn btn-sm btn-outline-info">View Requests</a>
                </div>
            </div>
        </div>
        <?php
            }
        }
        ?>
    </div>
</div>
<?php include_once('cfooter.php'); ?>
