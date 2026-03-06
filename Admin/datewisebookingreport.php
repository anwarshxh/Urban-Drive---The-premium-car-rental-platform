<?php
include("header.php");
include_once("../dboperation.php");
$obj = new dboperation();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Farmers Portal</title>
</head>

<body style="background-image:url(../Guest/images/account-bg.jpg)">
    <style>
        /* Make From/To labels highly readable */
        .date-label {
            color: #0b2230;
            /* dark, high-contrast color */
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.2px;
        }

        /* Ensure date inputs are clearly visible */
        .form-control.date-input {
            width: 500px;
            max-width: 100%;
        }
    </style>

    <form action="" method="POST">
        <div class="logo">
            <a href="./index.php">
                <br> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                <img src="img/logo.png" alt="">&nbsp; &nbsp;</a>
        </div>
        <div class="container" style="width:120%;margin-bottom: 5%;padding-top:0%">
            <div class="col-md-12"
                style="box-shadow: 2px 2px 15px #1b93e1; border-radius:0px; top: 14px; margin-left:94px;background-color:white;width:74%">
                <h2 style="text-align: center;margin-top: 6%;font-family: fantasy;padding-top:2%">DATEWISE BOOKING</h2>
                <br>
                <div class="row">
                    <div class="col-md-3" style="text-align:right">
                        <label class="date-label" for="fromdate">From date:</label>
                    </div>
                    <div class="col-md-6">
                        <input id="fromdate" name="fromdate" type="date" class="form-control date-input" required <?php echo 'max="' . date('Y-m-d') . '"'; ?> onchange="updateToDate()">
                        </td>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-3" style="text-align:right">
                        <label class="date-label" for="todate">To date:</label>
                    </div>
                    <div class="col-md-6">
                        <input id="todate" name="todate" type="date" class="form-control date-input" <?php echo 'max="' . date('Y-m-d') . '"'; ?> required>
                        </td>
                    </div>
                </div>
                <br>
                <div class="row">
                    <input type="submit" name="btnsubmit" value="Submit" class="btn btn-primary"
                        style="margin-left:71%;margin-bottom:2%;width: 114px;">
                </div>

                <br>
    </form>
    <form action="" method="POST">
        <?php

        if (isset($_POST["btnsubmit"])) {
            $fromdate = $_POST["fromdate"];
            $todate = $_POST["todate"];
            $_SESSION['fdate'] = $fromdate;
            $_SESSION['tdate'] = $todate;


            $s = 1;
            ?>

            <div class="col-md-12"
                style="box-shadow: 2px 2px 10px #1b93e1; border-radius:50px;margin-top:-15px;background-color:white">
                <br>
                <h2 style="text-align: center;margin-top: 6%;font-family: fantasy;">DATEWISE BOOKING REPORT</h2>
                <br>

                <div class="row">
                    <div class="col-md-3" style="text-align:right">
                        <label class="date-label" for="fromdate_display">From date:</label>
                    </div>
                    <div class="col-md-6">
                        <input id="fromdate_display" type="text" class="form-control" name="fromdate" readonly value="<?php echo $fromdate ?>"
                            style="width:500px;">
                        </td>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-3" style="text-align:right">
                        <label class="date-label" for="todate_display">To date:</label>
                    </div>
                    <div class="col-md-6">
                        <input id="todate_display" type="text" class="form-control" name="todate" readonly value="<?php echo $todate ?>"
                            style="width:500px;">
                        </td>
                    </div>
                </div>
                <br>
                <div style="padding-bottom:4%">
                    <table class="table table-hover"
                        style="border: 2px solid #adaaaa;margin-left:4px; box-shadow: 3px 3px 11px #777777; padding-bottom:content;background-color:white">

                        <th> No.</th>
                        <th>Customer Name</th>
                        <th>Vehcile Name</th>
                        <th>From Date</th>
                        <th>To Date</th>

                        <?php


                        $sql = "SELECT count(*) as count,customername,v.vehiclename,r.startdate,r.enddate FROM tbl_customer c inner join tbl_request r on c.customerid=r.customerid inner join tbl_vehicle v on r.vehicleid=v.vehicleid where r.requestdate >='$fromdate' and r.requestdate<='$todate' group by r.requestid";
                        $res = $obj->executequery($sql);

                        while ($display = mysqli_fetch_array($res)) {
                            echo "<tr>";
                            echo "<td>" . $s++ . "</td>";

                            echo "<td>" . $display["customername"] . "</td>";
                            echo "<td>" . $display["vehiclename"] . "</td>";
                            echo "<td>" . $display["startdate"] . "</td>";
                            echo "<td>" . $display["enddate"] . "</td>";

                            echo "</tr>";





                        }
                        echo "</table>";
                        ;
        }

        ?>
    </form>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
</body>

</html>





<script src="../jquery-3.6.0.min.js"></script>
<script>    
    function updateToDate() {
        var fromDateInput = document.getElementById('fromdate');
        var fromDateValue = fromDateInput ? fromDateInput.value : '';
        if (fromDateValue) {
            var toDateInput = document.getElementById('todate');
            if (toDateInput) {
                toDateInput.setAttribute('min', fromDateValue);
                // Clear the To date if it is before the new minimum
                if (toDateInput.value && toDateInput.value < fromDateValue) {
                    toDateInput.value = '';
                }
            }
        }
    }
</script>

<?php
include("footer.php");
?>