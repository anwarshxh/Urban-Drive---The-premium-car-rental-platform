<?php
include 'excel_controller.php';
$clinic = new DBController();
session_start();
$customerid=$_SESSION['customerid'];
$productResult = $clinic->runQuery("select v.vehiclename,p.date,p.amount from tbl_request r inner join tbl_vehicle v on r.vehicleid=v.vehicleid 
              inner join tbl_payment p on r.requestid=p.requestid where v.customerid='$customerid' and month(p.date)=month(curdate())");

  $month=date('m');
    $filename = "Export_paymentreport_".$month.".xls";
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    $isPrintHeader = false;
    if (! empty($productResult)) {
        foreach ($productResult as $row) {
            if (! $isPrintHeader) {
                echo implode("\t", array_keys($row)) . "\n";
                $isPrintHeader = true;
            }
            echo implode("\t", array_values($row)) . "\n";
        }
    }
    exit();

?>
