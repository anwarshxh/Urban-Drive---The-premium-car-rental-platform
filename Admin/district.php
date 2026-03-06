  <?php
    include("header.php");
    ?>
 
 <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Distict Form</h6>
                            <form action="districtaction.php" method="POST">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">District</label>
                                    <input type="district" class="form-control" id="district" name="districtname">
                                </div>
                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                <button type="clear" class="btn btn-danger">Cancel</button>

                            </form>
                        </div>
                    </div>
    <?php
    include("footer.php");
    ?>