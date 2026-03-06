<?php
include("header.php");
include('../dboperation.php');
$obj = new dboperation();

if (isset($_GET["companyid"])) {
    $cid = $_GET["companyid"];
    $sql = "select * from tbl_company where companyid='$cid'";
    $res = $obj->executequery($sql);
    $display = mysqli_fetch_array($res);
}
?>

<!-- Add: softer dark label style for readability -->
<style>
    .form-label-visible {
        color: #6b6f74ff;
        /* softer dark slate for readability */
        font-weight: 600;
        font-size: 15px;
        display: block;
        margin-bottom: 6px;
    }

    .form-label-visible label {
        margin: 0;
        display: block;
    }
</style>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Company Updation</h6>
                <form action="company_editaction.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <!-- apply readable label class -->
                        <span class="form-label-visible"><label>Company Name</label></span>
                        <input type="text" class="form-control" id="companyname" name="companyname"
                            placeholder="Enter Company name" value="<?php echo $display['companyname'] ?>">
                        <br>
                        <span class="form-label-visible"><label>Company Logo</label></span><br>
                        <img src="../uploads/<?php echo $display['image']; ?>" width="90" height="70" />
                        <input type="file" class="form-control" id="companyimage" name="companyimage">
                        <input type="hidden" name="Company_id" value="<?php echo $display["companyid"]; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary" name="submit">Confirm</button>
                    <button type="clear" class="btn btn-danger">Cancel</button>

                </form>
            </div>
        </div>
    </div>
</div>
<br><br><br><br><br><br><br><br>
<?php
include("footer.php");
?>