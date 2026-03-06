<?php
// Returns <option> items for models of a given company
if (isset($_POST['companyid'])) {
    $companyid = intval($_POST['companyid']);
    include_once('../dboperation.php');
    $obj = new dboperation();
    $sql = "SELECT modelid, modelname FROM tbl_model WHERE companyid = $companyid ORDER BY modelname";
    $result = $obj->executequery($sql);    
    while ($row = mysqli_fetch_array($result)) {
        echo '<option value="' . htmlspecialchars($row['modelid']) . '">' . htmlspecialchars($row['modelname']) . '</option>';
    }
}
