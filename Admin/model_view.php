<?php
include("header.php");
?>
<!-- Add: lighter-dark label style for visibility -->
<style>
.label-dark { color: #81858eff; font-weight:600; font-size:15px; }
</style>
<script src="../jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    // alert("a")
    $("#companyid").change(function () {
      // alert("a")
      var company_id = $(this).val();

      // alert(company_id)


      $.ajax({
        url: "getmodel.php",
        method: "POST",
        data: { companyid: company_id },
        success: function (response) {
          $("#model").html(response);
        },
        error: function () {
          $("#model").html("Error occurred while getting location!");
        }
      });
    });
  });
</script>

<?php
include_once("../dboperation.php");
$sql = "select * from tbl_company";
$obj = new dboperation();
$result = $obj->executequery($sql);
?>

<div class="container">
<div class="col-md-6 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">View Models</h4>
      <p class="card-description label-dark">Select a Company to view Models</p>

      <div class="form-group">
        <label class="label-dark">Select a Company</label>
        <select class="form-control" name="companyid" id="companyid">
          <option value="" disabled selected hidden>--------Select Company-----------</option>
          <?php
          while ($r = mysqli_fetch_array($result)) { ?>
            <option value="<?php echo $r["companyid"]; ?>">
              <?php echo $r["companyname"]; ?>
            </option>
          <?php } ?>


        </select>
      </div>



      <table class="table table-striped">
        <thead>
          <tr>
            <th>Sl.No</th>
            <th>Model Name</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="model">



        </tbody>
      </table>




    </div>
  </div>
  </body>

  </html>
  </div>
  </div>
  <br><br><br><br><br><br><br><br>

  <?php
  include_once('footer.php');
  ?>