<?php
include("header.php");
include('../dboperation.php');
$obj = new dboperation();

$sql = 'select * from tbl_company';
$res = $obj->executequery($sql);
?>

<!-- Replace the label style with a lighter dark tone for better balance -->
<style>
/* softer "light-dark" label: readable but not harsh */
.label-dark {
	color: #2c3e50;        /* lighter dark slate */
	font-weight: 600;      /* slightly less heavy */
	font-size: 15px;
	display: inline-block;
	margin-bottom: 6px;
}
.label-dark label { display:block; }
</style>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Model Registration</h6>
                <form action="model_action.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <span class="label-dark"><label for="companyid">Company</label></span>
                        <select name="companyid" class="form-control" id="companyid">
                            <option value="">Choose Company</option>
                            <?php
                           while($display = mysqli_fetch_array($res))
                           {
                            ?>
                            <option value="<?php echo $display['companyid']?>"><?php echo $display['companyname'];?></option>
                            <?php
                           }
                            ?>
                        </select>
                        <br>
                    </div>
                    <div class="mb-3">
                        <span class="label-dark"><label for="modelname">Model</label></span>    
                        <input type="text" class="form-control" id="modelname" name="modelname"
                            placeholder="Enter Model name">
                        <br>
                    </div>

                    <button type="submit" class="btn btn-primary" name="submit">Confirm</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>
<br><br><br><br><br><br><br><br><br>
<?php
include("footer.php");
?>
