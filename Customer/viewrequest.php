<?php
// session_start();
include_once('cheader.php');
include_once('../dboperation.php');
$obj = new dboperation();

$vehicleid = $_GET['vehicleid'];
if (!$vehicleid) {
    echo '<div class="container py-5"><div class="alert alert-danger">No vehicle selected.</div></div>';
    include_once('cfooter.php');
    exit;
}

// Fetch current and previous requests for this vehicle
$sql = "SELECT b.*, c.customername, c.email, c.contact, v.vehiclename
        FROM tbl_request b
        JOIN tbl_customer c ON b.customerid = c.customerid 
        JOIN tbl_vehicle v ON b.vehicleid = v.vehicleid
        WHERE v.vehicleid = '$vehicleid' ORDER BY b.requestid DESC";
$result = $obj->executequery($sql);
?>
<div class="container py-5">
    <h2 class="mb-4">Requests & Rental History</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Pick Up</th>
                    <th>Drop Off</th>
                    <th>Amount Paid</th>
                    <th>Status</th>
                    <th>Requested On</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) == 0) {
                    echo '<tr><td colspan="9" class="text-center">No requests or rental history for this vehicle.</td></tr>';
                } else {
                    $i = 1;
                    while ($row = mysqli_fetch_array($result)) {
                        $status = $row['status'];
                        $statusLabel = ($status == 'approved') ? '<span class="badge bg-success">Rented</span>' : (($status == 'pending') ? '<span class="badge bg-warning text-dark">Pending</span>' : '<span class="badge bg-secondary">History</span>');
                        echo '<tr>';
                        echo '<td>' . $i++ . '</td>';
                        echo '<td>' . htmlspecialchars($row['customername']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['contact']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['startdate']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['enddate']) . '</td>';
                        echo '<td>₹' . htmlspecialchars($row['totalamount']) . '</td>';
                        echo '<td>' . $statusLabel . '</td>';
                        echo '<td>' . htmlspecialchars(date('Y-m-d', strtotime($row['requestdate']))) . '</td>';
                        echo '</tr>';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
    <a href="myvehicle.php" class="btn btn-secondary mt-3">Back to My Vehicles</a>
</div>
<?php include_once('cfooter.php'); ?>
