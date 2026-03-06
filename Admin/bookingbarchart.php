<?php
// Move DB include above header so fragment mode can run without full page chrome
include_once('../dboperation.php');
$obj = new dboperation();
$sql1 = "SELECT count(*) as bookingcount, customername
FROM tbl_customer c 
INNER JOIN tbl_vehicle v on c.customerid=v.customerid INNER JOIN tbl_request r on r.vehicleid=v.vehicleid
GROUP BY c.customerid";
$result1 = $obj->executequery($sql1);
$date = date('Y-m-d');

if(isset($_GET['fragment']) && $_GET['fragment']=='1'){
    // Output only the chart container and required scripts (no header/footer)
    ?>
    <div id="booking_fragment" style="width:100%;height:100%;box-sizing:border-box;"></div>
    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <script>
    (function(){
        google.charts.load('current', { 'packages': ['corechart'] });
        google.charts.setOnLoadCallback(drawChart);
        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['Customer', 'Bookings'],
                <?php
                // echo rows safely
                while ($row = mysqli_fetch_array($result1)) {
                    $cust = addslashes($row["customername"]);
                    $cnt = (int)$row["bookingcount"];
                    echo "['{$cust}', {$cnt}],";
                }
                ?>
            ]);
            var options = {
                title: 'Bookings per Customer',
                legend: { position: 'none' },
                chartArea: { left: 60, top: 40, width: '85%', height: '70%' },
                vAxis: { minValue: 0, format: '0' },
                hAxis: { slantedText: true, slantedTextAngle: 45 },
                // keep sizing flexible for container
            };
            var chart = new google.visualization.ColumnChart(document.getElementById('booking_fragment'));
            chart.draw(data, options);
        }
        window.addEventListener('resize', function(){ if(typeof google !== 'undefined' && google.visualization) drawChart(); });
    })();
    </script>
    <?php
    exit;
}

include_once('header.php');
?>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load('current', { 'packages': ['corechart'] });
        google.charts.setOnLoadCallback(drawChart);
        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['customername', 'Number'],
                <?php
                while ($row = mysqli_fetch_array($result1)) {
                    echo "['" . $row["customername"] . "', " . $row["bookingcount"] . "],";
                }
                ?>
            ]);
            var options = {
                title: 'Percentage',
                pieHole: 0.4,
                width: 450,   // Increased chart width
                height: 300    // Increased chart height
            };
            var chart = new google.visualization.PieChart(document.getElementById('piechart'));
            chart.draw(data, options);
        }  
    </script>

<div class="page-wrapper">
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-7 align-self-center">
                
                <div class="d-flex align-items-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 p-0">
                            <!-- <li class="breadcrumb-item"><a href="index.html">Dashboard</a> -->
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>

             <div class="card" style="margin-left:30px;width:590px;">
                <div class="card-body" style="height: 477px;">

                    <div style="width:500px; margin-top:6%">
                        <h3 align="center" style="margin-left: 27px;">Pie Chart showing the Count of Booking</h3>
                        <br />
                        <div id="piechart" style="width: 300px; height: 500px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include_once('footer.php');
?>