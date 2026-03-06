     <?php
    include("header.php");
    include("../dboperation.php");
    $obj=new dboperation();
    $s="select * from tbl_vehicle v inner join tbl_customer c on v.customerid=c.customerid where v.status=''";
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
                                    <th scope="col">vehicle name</th>
                                    <th scope="col">Customer details</th>
                                    <th scope="col">rc number</th>
                                    <th scope="col">accept</th>
                                    <th scope="col">reject</th>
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
                                    <td><?php echo $r["vehiclename"];?></td>
                                    <td><?php echo $r["customername"];?><br>
                                        <?php echo $r["email"];?><br>
                                        <?php echo $r["contact"];?></td>
                                    <td><?php echo $r["rcnumber"];?></td>
                                    <td><a href="acceptvehicle.php?vehicleid=<?php echo $r["vehicleid"];?>">Accept</a></td>
                                    <td><a href="rejectvehicle.php?vehicleid=<?php echo $r["vehicleid"];?>">Reject</a></td>
                                 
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