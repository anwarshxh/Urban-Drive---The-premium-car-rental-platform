<?php
include("header.php");
include('../dboperation.php');
$obj = new dboperation();

if (isset($_GET["modelid"])) {
    $cid = $_GET["modelid"];
    $sql = "select * from tbl_model m inner join tbl_company c on m.companyid=c.companyid where m.modelid='$cid'";
    $res = $obj->executequery($sql);
    $display = mysqli_fetch_array($res);

?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-`12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Model Updation</h6>
                <form action="model_editaction.php" method="POST" enctype="multipart/form-data">
                     <div class="mb-3">
                        <span><label>Company</label></span>
                        <input type="text" class="form-control" value="<?php echo $display['companyname'] ?>" readonly>
                        <br>
                    </div>
                    <div class="mb-3">
                        <span><label>Model</label></span>
                        <input type="hidden" name="modelid" value="<?php echo $display["modelid"]; ?>">
                        <input type="text" class="form-control" id="modelname" name="modelname"
                            placeholder="Enter model name" value="<?php echo $display['modelname'] ?>">
                        <br>
                    </div>

                    <button type="submit" class="btn btn-primary" name="submit">Confirm</button>
                    <button type="clear" class="btn btn-danger">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
}
include("footer.php");
?>