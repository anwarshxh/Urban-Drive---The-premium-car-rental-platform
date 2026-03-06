<?php
include("header.php");
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Company Form</h6>
                <form action="company_action.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <input type="text" class="form-control" id="companyname" name="companyname"
                            placeholder="Enter Company name" required pattern="[A-Z][a-zA-Z\s]*"
                            title="Name must start with a capital letter and contain only letters and spaces">
                        <br>
                        <input type="file" class="form-control" id="companyimage" name="companyimage">
                    </div>
                    <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                    <button type="clear" class="btn btn-danger">Cancel</button>

                </form>
            </div>
        </div>
    </div>
</div>
<br><br><br><br><br><br><br><br><br><br><br><br><br>
<?php
include("footer.php");
?>