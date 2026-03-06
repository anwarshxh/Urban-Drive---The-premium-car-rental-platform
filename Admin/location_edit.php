<?php
include("header.php");
include('../dboperation.php');
$obj = new dboperation();

if (isset($_GET["locationid"])) {
    $cid = $_GET["locationid"];
    $sql = "select * from tbl_location where locationid='$cid'";
    $res = $obj->executequery($sql);
    $display = mysqli_fetch_array($res);
}

// --- NEW: load districts for the select ---
$distSql = "SELECT districtid, districtname FROM tbl_district ORDER BY districtname";
$distRes = $obj->executequery($distSql);
?>

<!-- Add: lighter-dark label style for readability -->
<style>
.form-label-visible {
    color: #868d98ff; /* softer dark slate */
    font-weight: 600;
    font-size: 14px;
    display: block;
    margin-bottom: 6px;
}
</style>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6"> <!-- fixed: removed stray backtick -->
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Location Updation</h6>
                <form action="location_editaction.php" method="POST" enctype="multipart/form-data">
                     <div class="mb-3">
                        <span class="form-label-visible"><label for="districtid">District</label></span>

                       <select class="form-control" name="districtid" id="districtid">
                        <option value="">Choose District</option>
                        <?php
                        while($d = mysqli_fetch_assoc($distRes)) {
                            $sel = (isset($display['districtid']) && $display['districtid'] == $d['districtid']) ? ' selected' : '';
                            echo '<option value="'.htmlspecialchars($d['districtid']).'"'.$sel.'>'.htmlspecialchars($d['districtname']).'</option>';
                        }
                        ?>
                       </select>
                        <br>
                    </div>
                    <div class="mb-3">
                        <span class="form-label-visible"><label for="locationname">Location Name</label></span>
                        <input type="hidden" name="locationid" value="<?php echo htmlspecialchars($display["locationid"]); ?>">
                        <input type="text" class="form-control" id="locationname" name="locationname"
                            placeholder="Enter location name" value="<?php echo htmlspecialchars($display['locationname']); ?>">
                        <br>
                    </div>

                    <button type="submit" class="btn btn-primary" name="submit">Confirm</button>
                    <button type="button" class="btn btn-light" onclick="history.back();">Cancel</button> <!-- changed -->
                </form>
            </div>
        </div>
    </div>
</div>
<br><br><br><br><br><br><br><br><br><br>
<?php
include("footer.php");
?>