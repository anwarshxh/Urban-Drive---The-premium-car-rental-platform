<?php
	if(isset($_POST["companyid"])) 
	{
		$companyid = $_POST["companyid"];

		// You can replace this code with a database query to retrieve the states for the selected country
		include_once("../dboperation.php");
       echo $sql="select * from tbl_model where companyid=$companyid";
        $obj=new dboperation();
        $result=$obj->executequery($sql);
        $s=1;
?>

<?php
while($row=mysqli_fetch_array($result))
{
?>

<tr>
        <td><?php echo $s++; ?></td>
        <td><?php echo $row["modelname"]; ?></td>
       
        <td>
          <a href="model_edit.php?modelid=<?php echo $row["modelid"];?>" class="btn btn-primary">Edit</a>
          <a href="model_delete.php?modelid=<?php echo $row["modelid"];?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
        </td>
      </tr>
      
      
      
      <?php
}
	}
?>
