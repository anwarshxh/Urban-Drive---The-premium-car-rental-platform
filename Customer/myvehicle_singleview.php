
<?php
include_once("../dboperation.php");
include("cheader.php");
$obj = new dboperation();
$vehicleid = $_GET['vehicleid'];
$sql = "select * from tbl_vehicle v
       join tbl_model m on v.modelid=m.modelid
       join tbl_company c on m.companyid=c.companyid
       where v.vehicleid='$vehicleid'";
$result = $obj->executequery($sql); 
$row = mysqli_fetch_array($result);
?>
<style>
body {
  background: linear-gradient(120deg, #f8fafc 0%, #e9ecef 100%);
}
.single-vehicle-hero {
  background: #fff;
  border-radius: 1.5rem;
  box-shadow: 0 4px 32px rgba(0,0,0,0.10);
  margin: 2.5rem auto;
  padding: 2.5rem 1.5rem 2rem 1.5rem;
  /* max-width: 1000px; */
}
.single-vehicle-carousel {
  min-height: 320px;
  background: #f5f5f5;
  border-radius: 1rem;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  overflow: hidden;
  margin-bottom: 2rem;
}
.single-vehicle-details h1 {
  font-size: 2.2rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}
.single-vehicle-details .price {
  font-size: 1.7rem;
  color: #ea001e;
  font-weight: 600;
  margin-bottom: 1.2rem;
}
.single-vehicle-grid {
  margin-bottom: 1.5rem;
}
.single-vehicle-grid .col-6 {
  margin-bottom: 1rem;
}
.single-vehicle-grid i {
  color: #0d6efd;
  margin-right: 0.5rem;
}
.single-vehicle-book {
  margin-top: 1.5rem;
  text-align: center;
}
</style>

<div class="container single-vehicle-hero">
  <div class="row g-0 align-items-stretch flex-column flex-md-row">
    <!-- Left: Image Carousel -->
    <div class="col-md-6 pe-md-4 mb-4 mb-md-0 d-flex align-items-center justify-content-center">
      <div id="vehicleImageCarousel" class="carousel slide single-vehicle-carousel w-100" data-bs-ride="carousel" style="background: #f5f5f5;">
        <div class="carousel-inner">
          <div class="carousel-item active" style="height: 400px;">
            <img src="../Uploads/<?php echo $row['image1']; ?>" class="d-block img-fluid" style="height:400px;width:700px;max-width:100%;object-fit:cover;object-position:center;" alt="Vehicle Image 1">
          </div>
          <div class="carousel-item" style="height: 400px;">
            <img src="../Uploads/<?php echo $row['image2']; ?>" class="d-block img-fluid" style="height:400px;width:700px;max-width:100%;object-fit:cover;object-position:center;" alt="Vehicle Image 2">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#vehicleImageCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#vehicleImageCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
    <!-- Right: Details -->
    <div class="col-md-6 d-flex align-items-center">
      <div class="single-vehicle-details ps-md-4" style="margin-left: 50px;">
        <h1 class="mb-2" style="font-size:2.3rem;font-weight:700;letter-spacing:1px;"><?php echo htmlspecialchars($row['vehiclename']); ?></h1>
        <div class="mb-3">
          <span class="badge bg-primary me-2">Model: <?php echo htmlspecialchars($row['modelname']); ?></span>
          <span class="badge bg-secondary">Company: <?php echo htmlspecialchars($row['companyname']); ?></span>
        </div>
        <div class="price mb-3">&#8377;<?php echo htmlspecialchars($row['perdayamount']); ?> <span style="font-size:1rem;font-weight:400;">/day</span></div>
        <div class="single-vehicle-grid row mb-3">
          <div class="col-6 mb-2"><i class="fa fa-users"></i> <span class="fw-semibold">Seats:</span> <?php echo htmlspecialchars($row['seat']); ?></div>
          <div class="col-6 mb-2"><i class="fa fa-cogs"></i> <span class="fw-semibold">Transmission:</span> <?php echo htmlspecialchars($row['transmission']); ?></div>
          <div class="col-6 mb-2"><i class="fa fa-calendar"></i> <span class="fw-semibold">Year:</span> <?php echo htmlspecialchars($row['year']); ?></div>
          <div class="col-6 mb-2"><i class="fa fa-gas-pump"></i> <span class="fw-semibold">Fuel:</span> <?php echo htmlspecialchars($row['fueltype']); ?></div>
          <div class="col-6 mb-2"><i class="fa fa-id-card"></i> <span class="fw-semibold">KL No:</span> <?php echo htmlspecialchars($row['regno']); ?></div>
          <div class="col-6 mb-2"><i class="fa fa-road"></i> <span class="fw-semibold">Per KM:</span> &#8377;<?php echo htmlspecialchars($row['perkm']); ?></div>
        </div>
        <div class="single-vehicle-book mt-4">
          <a href="editmyvehicle.php?vehicleid=<?php echo $vehicleid; ?>" class="btn btn-lg btn-primary px-5 py-3 shadow me-3">Edit</a>
          <a href="requestview.php?vehicleid=<?php echo $vehicleid; ?>" class="btn btn-lg btn-info px-5 py-3 shadow">View Requests</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include("cfooter.php"); ?>
