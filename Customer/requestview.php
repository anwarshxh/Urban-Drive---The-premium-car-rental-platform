<?php
// session_start();
include_once('cheader.php');
include_once('../dboperation.php');
$obj = new dboperation();
$customerid = $_SESSION['customerid'];

$sql = "select * from tbl_request r inner join tbl_vehicle v on r.vehicleid=v.vehicleid inner join tbl_customer c on r.customerid=c.customerid where v.customerid='$customerid' and r.status='Requested'";
$result = $obj->executequery($sql); 
?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white" style="background-color: #1f2e4e !important;">
            <h3 class="mb-0" style="color: white !important;text-align: center;">Vehicle Booking Requests</h3>
        </div>
        <?php
        if(mysqli_num_rows($result) == 0)
        {
            echo "<h4 style='text-align:center; margin-top:20px; margin-bottom:20px;'>No Requests Found</h4>";
        }
        else
        {
        ?>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Vehicle Details</th>
                            <th scope="col">Licence</th>
                            <!-- Optional: Action buttons -->
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
                            <th scope="col">Total Amount</th>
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
                                <td><?php echo $display['customername']; ?></td>
                                <td>
                                    <?php echo $display['vehiclename']; ?><br>
                                    Per Day Amount: <?php echo $display['perdayamount'];?>
                                </td>
                                <td>
                                    <a href="../Uploads/<?php echo $display['licence']; ?>" target="_blank">
                                        <img src="../Uploads/<?php echo $display['licence']; ?>" alt="Licence Image" style="width:100px; height:100px;">
                                    </a>
                                </td>
                                <td><?php echo date('d-m-Y', strtotime($display['startdate'])); ?></td>
                               <td><?php echo date('d-m-Y', strtotime($display['enddate'])); ?></td>
                                <td>&#8377; <?php echo $display['totalamount']; ?></td>
                                <td>
                                    <a href="acceptrequest.php?id=<?php echo $display['requestid']; ?>" class="btn btn-success btn-sm">Approve</a>
                                    <a href="rejectrequest.php?id=<?php echo $display['requestid']; ?>" class="btn btn-danger btn-sm">Reject</a>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
        }
        ?>
    </div>
</div>

<?php
include_once('cfooter.php');
?>