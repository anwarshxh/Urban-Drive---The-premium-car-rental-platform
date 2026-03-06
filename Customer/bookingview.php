<?php
// session_start();
include_once('cheader.php');
include_once('../dboperation.php');
$obj = new dboperation();
$customerid = $_SESSION['customerid'];

$sql = "select r.*,c.*,v.vehiclename,v.image1,v.perdayamount from tbl_request r inner join tbl_vehicle v on r.vehicleid=v.vehicleid inner join tbl_customer c on r.customerid=c.customerid where r.customerid='$customerid'";
$result = $obj->executequery($sql);
?>

<!-- Page-scoped styles: enlarge action buttons and badges in the bookings table -->
<style>
/* make table action buttons more prominent */
.table .btn {
    padding: .62rem .95rem;
    font-size: 1.05rem;
    line-height: 1.25;
    border-radius: .6rem;
    min-width: 110px;
    box-shadow: 0 6px 14px rgba(2,6,23,0.08);
}

/* slightly different sizing for small buttons kept for consistency */
.table .btn.btn-sm {
    padding: .52rem .75rem;
    font-size: 1rem;
    min-width: 96px;
}

/* enlarge status badges for better legibility */
.table .badge {
    padding: .45rem .8rem;
    font-size: 1rem;
    border-radius: .6rem;
}

/* responsive tweak: reduce slightly on very small screens */
@media (max-width: 575px) {
    .table .btn, .table .badge {
        font-size: .95rem;
        padding: .45rem .6rem;
        min-width: 88px;
    }
}
</style>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white" style="background-color: #1f2e4e !important;">
            <h3 class="mb-0" style="color: white !important;text-align: center;">My Booking</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Booking Date</th>
                            <th scope="col">Vehicle Details</th>
                             <th scope="col">Vehicle Image</th>
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
                            <th scope="col">Total Amount</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        while ($display = mysqli_fetch_array($result)) {
                            ?>
                            <tr>
                                <th scope="row"><?php echo $i++; ?></th>
                                <td><?php echo date('d-m-Y', strtotime($display['requestdate'])); ?></td>
                                <td>
                                    <?php echo $display['vehiclename']; ?><br>
                                    Per Day Amount: <?php echo $display['perdayamount']; ?>
                                </td>
                                <td>
                                    <img src="../Uploads/<?php echo $display['image1']; ?>" alt="Vehicle Image" style="width:170px; height:100px;">
                                </td>
                                <!-- <td>
                                    <a href="../Uploads/<?php echo $display['licence']; ?>" target="_blank">
                                        <img src="../Uploads/<?php echo $display['licence']; ?>" alt="Licence Image"
                                            style="width:100px; height:100px;">
                                    </a>
                                </td> -->
                                <td><?php echo date('d-m-Y', strtotime($display['startdate'])); ?></td>
                                <td><?php echo date('d-m-Y', strtotime($display['enddate'])); ?></td>
                                <td>&#8377; <?php echo $display['totalamount']; ?></td>
                                <td><?php echo $display['status']; ?></td>
                                <td>
                                    <?php
                                    $status = trim((string)$display['status']);
                                    if ($status === 'Accepted') {
                                        // allow payment for accepted reservations
                                        ?>
                                        <a href="payment.php?id=<?php echo htmlspecialchars($display['requestid']); ?>"
                                            class="btn btn-success btn-sm">Pay Now</a>
                                        <?php
                                    } elseif ($status === 'Rejected') {
                                        // show rejected as a red badge (no action)
                                        ?>
                                        <span class="badge bg-danger">Rejected</span>
                                        <?php
                                    } elseif ($status === 'Paid') {
                                        // when already paid, show Completed badge
                                        ?>
                                        <span class="badge bg-success">Completed</span>
                                        <?php
                                    } else {
                                        // show actual status or a default label
                                        echo htmlspecialchars($status ?: 'Pending');
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include_once('cfooter.php');
?>