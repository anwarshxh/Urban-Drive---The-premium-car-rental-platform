<?php
include("header.php");
include_once('../dboperation.php');
$obj = new dboperation();

// prepare pie chart data for inline use
$sqlChart = "SELECT count(*) as bookingcount, customername
FROM tbl_customer c 
INNER JOIN tbl_vehicle v on c.customerid=v.customerid
INNER JOIN tbl_request r on r.vehicleid=v.vehicleid
GROUP BY c.customerid";
$chartRes = $obj->executequery($sqlChart);
$chartRows = [];
while($r = mysqli_fetch_assoc($chartRes)) { $chartRows[] = $r; }

// Add: compute today's sales and month-to-date revenue from tbl_payment
$today = date('Y-m-d');
$sqlToday = "SELECT IFNULL(SUM(amount),0) AS todaysales FROM tbl_payment WHERE DATE(`date`) = '$today'";
$resToday = $obj->executequery($sqlToday);
$todaySales = 0.0;
if ($rowT = mysqli_fetch_assoc($resToday)) { $todaySales = (float)$rowT['todaysales']; }
$todaySalesDisplay = '$' . number_format($todaySales, 2);

$sqlMonth = "SELECT IFNULL(SUM(amount),0) AS monthrevenue FROM tbl_payment WHERE MONTH(`date`) = MONTH(CURDATE()) AND YEAR(`date`) = YEAR(CURDATE())";
$resMonth = $obj->executequery($sqlMonth);
$monthRevenue = 0.0;
if ($rowM = mysqli_fetch_assoc($resMonth)) { $monthRevenue = (float)$rowM['monthrevenue']; }
$monthRevenueDisplay = '$' . number_format($monthRevenue, 2);

// Add: compute total customers for "Active Customers" KPI
$sqlCust = "SELECT COUNT(*) AS custcount FROM tbl_customer";
$resCust = $obj->executequery($sqlCust);
$customerCount = 0;
if ($rowC = mysqli_fetch_assoc($resCust)) {
    $customerCount = (int)$rowC['custcount'];
}
$customerCountDisplay = number_format($customerCount);

// Add: compute transactions in the current week (based on tbl_payment.`date`)
$weekSql = "SELECT COUNT(*) AS weektx FROM tbl_payment WHERE YEARWEEK(`date`, 1) = YEARWEEK(CURDATE(), 1)";
$resWeek = $obj->executequery($weekSql);
$weekTx = 0;
if ($rw = mysqli_fetch_assoc($resWeek)) { $weekTx = (int)$rw['weektx']; }
$weekTxDisplay = number_format($weekTx);
?>
<main role="main" class="container-fluid pt-4 px-4" aria-label="Main content">
	<!-- Hero / Breadcrumb (polished) -->
	<div class="row mb-3 align-items-center">
		<div class="col-md-8">
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0">
					<li class="breadcrumb-item"><a href="index.php">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Dashboard</li>
				</ol>
				<h1 class="h5 mt-2 mb-0">Welcome back, <strong>Administrator</strong></h1>
				<small class="text-muted">Your dashboard overview</small>
			</nav>
		</div>
		<div class="col-md-4 text-md-end mt-3 mt-md-0">
			<button class="btn btn-primary btn-sm" aria-label="Create report">Create Report</button>
		</div>
	</div>

	<!-- KPI Cards -->
	<div class="row g-4 mb-4">
		<div class="col-sm-6 col-md-3">
			<div class="card-compact shadow-soft">
				<div class="d-flex align-items-center">
					<div class="me-3">
						<i class="fa fa-dollar-sign fa-2x text-success" aria-hidden="true"></i>
					</div>
					<div class="flex-grow-1">
						<small class="text-muted">Today Sales</small>
						<h5 class="mb-0"><?php echo $todaySalesDisplay; ?></h5>
						<small class="text-success">payments on today</small>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-md-3">
			<div class="card-compact shadow-soft">
				<div class="d-flex align-items-center">
					<div class="me-3">
						<i class="fa fa-shopping-cart fa-2x text-primary"></i>
					</div>
					<div class="flex-grow-1">
						<small class="text-muted">New Orders (This Week)</small>
						<h5 class="mb-0"><?php echo $weekTxDisplay; ?></h5>
						<small class="text-primary">Transactions in current week</small>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-md-3">
			<div class="card-compact shadow-soft">
				<div class="d-flex align-items-center">
					<div class="me-3">
						<i class="fa fa-users fa-2x text-warning"></i>
					</div>
					<div class="flex-grow-1">
						<small class="text-muted">Active Customers</small>
						<h5 class="mb-0"><?php echo $customerCountDisplay; ?></h5>
						<small class="text-warning">Total customers in system</small>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-md-3">
			<div class="card-compact shadow-soft">
				<div class="d-flex align-items-center">
					<div class="me-3">
						<i class="fa fa-chart-line fa-2x text-danger"></i>
					</div>
					<div class="flex-grow-1">
						<small class="text-muted">Month-to-date Revenue</small>
						<h5 class="mb-0"><?php echo $monthRevenueDisplay; ?></h5>
						<small class="text-danger">Transactions of the month</small>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Charts + Datewise Booking (adjusted: same row, perfect size) -->
	<style>
	/* KPI card visual styles */
	.card-compact {
		background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
		border: 1px solid rgba(255,255,255,0.02);
		border-radius: 12px;
		padding: 14px;
		box-sizing: border-box;
		transition: transform 150ms ease, box-shadow 100ms ease;
		color: inherit;
	}
	.card-compact + .card-compact { margin-top: 8px; }

	/* small, soft shadow to make each card visible */
	.card-compact {
		box-shadow: 0 6px 18px rgba(2,6,23,0.18);
	}
	/* subtle hover lift */
	.card-compact:hover {
		transform: translateY(-4px);
		box-shadow: 0 14px 30px rgba(2,6,23,0.22);
	}

	/* icon container for consistent look */
	.card-compact .me-3 {
		min-width:56px;
		min-height:56px;
		display:flex;
		align-items:center;
		justify-content:center;
		border-radius:10px;
		background: rgba(255,255,255,0.02);
	}
	.card-compact .me-3 i {
		font-size:20px;
	}

	/* make small text muted and readable on dark bg */
	.card-compact small.text-muted { color: rgba(255,255,255,0.65); }

	/* chart-box keeps both columns same visual height; responsive adjustments */
	.chart-box { width:100%; height:420px; overflow:hidden; border-radius:8px; padding:12px; background:#fff; box-sizing:border-box; }

	/* UPDATED: visible border + subtle, small shadow for chart boxes */
	.chart-box.bordered {
		border: 1px solid rgba(6,182,212,0.08);
		/* small, soft shadow to lift the chart boxes off the page */
		box-shadow: 0 6px 18px rgba(2,6,23,0.10);
		background: #fff;
	}

	/* NEW: slight inner/edge shadow on chart content for depth */
	.chart-box .pie-inner,
	.chart-box .datewise-inner {
		box-shadow: inset 0 1px 6px rgba(2,6,23,0.04);
		border-radius: 6px;
	}
	@media (max-width: 991px) {
		.chart-box { height:360px; }
	}
	@media (max-width: 575px) {
		.chart-box { height:300px; padding:8px; }
		.chart-actions { margin-top:10px; text-align:center; }
	}
	.pie-inner { width:100%; height:100%; }
	.datewise-inner { width:100%; height:100%; display:flex; flex-direction:column; gap:8px; }
	.datewise-form { display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
	.datewise-form .form-control { max-width:220px; }
	.datewise-results { flex:1 1 auto; overflow:auto; margin-top:6px; }
	.datewise-results table { width:100%; }
	</style>

	<div class="row g-4 mb-4">
		<div class="col-lg-6">
			<!-- added class "bordered" -->
			<div class="chart-box bordered">
				<div class="d-flex align-items-center justify-content-between mb-2">
					<h6 class="mb-0">Booking Count</h6>
					<small class="text-muted">Bookings by customer</small>
				</div>
				<div id="piechartWrapper" class="pie-inner" role="img" aria-label="Bookings per customer chart">
					<!-- pie chart will be drawn here -->
				</div>
				<div class="chart-actions text-end mt-2">
					<a class="btn btn-sm btn-outline-primary" href="bookingbarchart.php" target="_blank" rel="noopener">Open full booking report</a>
				</div>
			</div>
		</div>

		<div class="col-lg-6">
			<!-- added class "bordered" -->
			<div class="chart-box bordered">
				<div class="d-flex align-items-center justify-content-between mb-2">
					<h6 class="mb-0">Date-wise Booking</h6>
					<small class="text-muted">Filter by request date</small>
				</div>

				<?php
				// process datewise form submission (keeps compact presentation)
				$dateResults = [];
				$fromdate = $todate = '';
				if (isset($_POST["btnsubmit"])) {
					$fromdate = $_POST["fromdate"];
					$todate = $_POST["todate"];
					$sql = "SELECT c.customername, v.vehiclename, r.startdate, r.enddate
						FROM tbl_customer c
						INNER JOIN tbl_request r ON c.customerid = r.customerid
						INNER JOIN tbl_vehicle v ON r.vehicleid = v.vehicleid
						WHERE r.requestdate >= '$fromdate' AND r.requestdate <= '$todate'
						ORDER BY r.requestdate DESC";
					$res = $obj->executequery($sql);
					while ($row = mysqli_fetch_assoc($res)) {
						$dateResults[] = $row;
					}
				}
				?>

				<div class="datewise-inner">
					<form method="POST" class="datewise-form" aria-label="Datewise booking filter">
						<div>
							<label class="form-label visually-hidden" for="fromdate">From</label>
							<input id="fromdate" name="fromdate" type="date" class="form-control form-control-sm" required max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($fromdate); ?>">
						</div>
						<div>
							<label class="form-label visually-hidden" for="todate">To</label>
							<input id="todate" name="todate" type="date" class="form-control form-control-sm" required max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($todate); ?>">
						</div>
						<div>
							<button type="submit" name="btnsubmit" class="btn btn-primary btn-sm">Apply</button>
						</div>
					</form>

					<div class="datewise-results">
						<?php if (!empty($dateResults)) : ?>
							<table class="table table-sm table-hover mb-0 align-middle">
								<thead class="table-light">
									<tr>
										<th>#</th>
										<th>Customer</th>
										<th>Vehicle</th>
										<th>From</th>
										<th>To</th>
									</tr>
								</thead>
								<tbody>
									<?php $i = 1; foreach ($dateResults as $r): ?>
										<tr>
											<td><?php echo $i++; ?></td>
											<td><?php echo htmlspecialchars($r['customername']); ?></td>
											<td><?php echo htmlspecialchars($r['vehiclename']); ?></td>
											<td><?php echo htmlspecialchars($r['startdate']); ?></td>
											<td><?php echo htmlspecialchars($r['enddate']); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						<?php else: ?>
							<div class="text-center text-muted small" style="margin-top:36px;">
								No results. Select a date range and click Apply.
							</div>
						<?php endif; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
	<!-- end charts/datewise row -->

	<!-- move Google Charts loader/draw to DOMContentLoaded and emit data via PHP -->
	<script src="https://www.gstatic.com/charts/loader.js"></script>
	<script>
	document.addEventListener('DOMContentLoaded', function(){
		// pie chart data emitted by PHP
		var pieDataRows = [
			<?php
			// emit JS array rows safely
			foreach ($chartRows as $r) {
				$c = addslashes($r['customername']);
				$cnt = (int)$r['bookingcount'];
				echo "['{$c}', {$cnt}],";
			}
			?>
		];

		if (pieDataRows.length > 0) {
			google.charts.load('current', { packages: ['corechart'] });
			google.charts.setOnLoadCallback(function(){
				var data = new google.visualization.DataTable();
				data.addColumn('string', 'Customer');
				data.addColumn('number', 'Bookings');
				data.addRows(pieDataRows);

				var options = {
					title: 'Bookings per Customer',
					pieHole: 0.35,
					legend: { position: 'right', alignment: 'center' },
					chartArea: { left: 20, top: 20, width: '70%', height: '80%' },
					height: document.getElementById('piechartWrapper').clientHeight,
					width: document.getElementById('piechartWrapper').clientWidth,
					tooltip: { textStyle: { fontSize: 12 } }
				};

				var chart = new google.visualization.PieChart(document.getElementById('piechartWrapper'));
				chart.draw(data, options);

				// redraw on resize
				window.addEventListener('resize', function(){
					options.height = document.getElementById('piechartWrapper').clientHeight;
					options.width = document.getElementById('piechartWrapper').clientWidth;
					chart.draw(data, options);
				});
			});
		} else {
			document.getElementById('piechartWrapper').innerHTML = '<div class="text-center text-muted" style="padding-top:30%;">No booking data available</div>';
		}
	});
	</script>
</main>

<?php
include("footer.php");
?>