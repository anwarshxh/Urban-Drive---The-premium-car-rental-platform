<?php
include("cheader.php");
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>>Urban Drive</title>
</head>

<body>
    <form action="Excel/excel_paymentreport.php" method="post">
        <div class="logo">
            <a href="./index.php">
                <br> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                <img src="img/ud_logo.png" alt="">&nbsp; &nbsp;</a>
        </div>
        <div class="container" style="width:100%;margin-left:15%;margin-bottom: 5%;">
            <div class="row">
                <div class="col-md-12"
                    style="box-shadow: 2px 2px 10px #1b93e1; border-radius:15px; top: 106px;margin-bottom: 59px;margin-left: -51px;width: 96%;">
                    <div class="row" style="margin-left: -173%;margin-top: 2%;margin-bottom: -5%;">
                        <input type="submit" name="addnew" value="Export" class="btn btn-primary"
                            style="margin-left: 91%;width: 203px;">
                    </div>
                    <h2 style="text-align: center;margin-top: 6%;font-family: fantasy;">PAYMENT REPORT</h2>
                    <div class="form-horizontal" style="margin-left:0px;">
                        <table class="table table-hover"
                            style="border: 2px solid #adaaaa; box-shadow: 3px 3px 11px #777777; margin-bottom:7%">

                            <tr>
                                <th> Sl.No </th>
                                <th> Vehicle Name </th>
                                <th> Paid Date </th>
                                <th> Amount </th>
                            </tr>

                            <?php
                            include_once("../dboperation.php");
                            $obj = new dboperation();
                            $s = 1;
                            $customerid = $_SESSION['customerid'];
                            // $sql="select p.Product_name,p.* from tbl_productpost p inner join tbl_booking b on b.Customer_id=de.department_id";
                            $sql = "select * from tbl_request r inner join tbl_vehicle v on r.vehicleid=v.vehicleid 
              inner join tbl_payment p on r.requestid=p.requestid where v.customerid='$customerid' and month(p.date)=month(curdate())";
                            $res = $obj->executequery($sql);
                            if (mysqli_num_rows($res) > 0) {
                                while ($display = mysqli_fetch_array($res)) {
                                    ?>
                                    <tr>
                                        <td class="py-1"><?php echo $s++; ?></td>
                                        <td> <?php echo $display["vehiclename"]; ?></td>
                                        <td> <?php echo $display["date"]; ?></td>
                                        <td>&#8377; <?php echo $display["amount"]; ?></td>
                                    </tr>
                                    <?php
                                }
                            }else
                            {
                                ?>
                                <tr>
                                    <td colspan="4">
                                        <h4 style='text-align:center; margin-top:20px; margin-bottom:20px;'>No Payment Done In this month</h4>
                                        </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </table>

                    </div>
                </div>
            </div>
            <div> </div>
        </div>
        </div>
    </form>
</body>

</html>
<?php
include("cfooter.php");
?>