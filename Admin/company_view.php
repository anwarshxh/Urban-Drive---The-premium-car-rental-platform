    <?php
    include("header.php");
    include("../dboperation.php");
    $obj=new dboperation();
    $s="select * from tbl_company";
    $res=$obj->executequery($s);
    ?>
 <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Companies</h6>
                        <a href="">Show All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr class="text-dark">
                                    <th scope="col">Id</th>
                                    <th scope="col">Company</th>
                                    <th scope="col">Logo</th>
                                    <!-- <th scope="col">Customer</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th> -->
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i=1;
                            while($r=mysqli_fetch_array($res))
                            {
                                ?>
                                <tr>
                                    <td><?php echo $i++;?></td>
                                    <td><?php echo $r['companyname'];?></td>
                                    <td><img src="../uploads/<?php echo $r['image']; ?>" width="80" height="60" /></td>
                                    <td><a class="btn btn-primary" href="company_edit.php?companyid=<?php echo $r["companyid"];?>">Edit</a></td>
                                    <td><a class="btn btn-danger" href="company_deletion.php?companyid=<?php echo $r["companyid"];?>">Delete</a></td>
                            </tr>
                            <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
               <?php
    include("footer.php");
    ?>