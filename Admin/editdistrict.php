<?php
    include("header.php");
    include('../dboperation.php');
    $obj=new dboperation();

    if(isset($_GET["districtid"]))
    {
        $cid=$_GET["districtid"];
        $sql="select * from tbl_district where districtid='$cid'";
        $res=$obj->executequery($sql);
        $display=mysqli_fetch_array($res);
    }
    ?>
 
 <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-`12 col-xl-6">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">district Updation</h6>
                            <form action="editaction_district.php" method="POST"  enctype="multipart/form-data">
                                <div class="mb-3">
                                    <span><label>District Name</label></span>
                                     <input type="hidden" name="districtid" value="<?php echo $display["districtid"];?>">
                                    <input type="text" class="form-control" id="districtname" name="districtname" placeholder="Enter District name" value="<?php echo $display['districtname']?>">
                                    <br>
                                </div>

                                <button type="submit" class="btn btn-primary" name="submit">Confirm</button>
                                <button type="clear" class="btn btn-danger">Cancel</button>

                            </form>
                        </div>
                    </div>
    <?php
    include("footer.php");
    ?>