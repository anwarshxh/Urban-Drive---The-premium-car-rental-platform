     <?php
    include("header.php");
    include("../dboperation.php");
    $obj=new dboperation();
    $s="select * from tbl_district";
    $res=$obj->executequery($s);
    ?>
 <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Districts</h6>
                        <a href="">Show All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr class="text-dark">
                                    <th scope="col">Id</th>
                                    <th scope="col">District</th>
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
                                    <td><?php echo $r["districtname"];?></td>
                                    <td><a href="editdistrict.php?districtid=<?php echo $r["districtid"];?>">Edit</a></td>
                                    <td><a href="deletedistrict.php?districtid=<?php echo $r["districtid"];?>">Delete</a></td>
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