<?php include("admin_header.php");?>

 <!-- blog section -->
  <section class="blog_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
			Review Detail
        </h2>
      </div>
      <div class="row">
        <div class="col-md-12">
           <table class="table table-striped">
			<tr>
			<th>Review Id</th>
			<th>Product Id</th>
			<th>Review Message</th>
			<th>Review Date</th>
			<th>User ID</th>
			<th>Review Photo</th>
			<!--<th>Edit</th>-->
			<th>Delete</th>
			</tr>
			<?php 
			include("connect.php");
			$q="select * from review_master_tbl";
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_array($res))
			{
			?>
			<tr>
			<td><?php print $row[0];?></td>
			<td>
			<?php 
			$prod_id=$row[1];
			$q1="select * from product_master_tbl where prod_id=$prod_id ";
			$res1=mysqli_query($con,$q1);
			while($row1=mysqli_fetch_row($res1))
			{
				print $row1[1];
			}
			?>
			</td>
			<td><?php print $row[2];?></td>
			<td><?php print $row[3];?></td>
			<td>
			<?php 
			$user_id=$row[4];
			$q1="select * from user_master_tbl where user_id=$user_id ";
			$res1=mysqli_query($con,$q1);
			while($row1=mysqli_fetch_row($res1))
			{
				print $row1[1];
			}
			?>
			</td>
			<td><img src="<?php print $row[5];?>" height="100" width="100"></td>
			<!--<td><a href="review_master_edit.php?review_id=<?php print $row[0];?>"><input type="button" value="Edit" class="btn btn-success"></td>-->
			<td><a href="review_master_delete_code.php?review_id=<?php print $row[0];?>"><input type="button" value="Delete" class="btn btn-danger"></td>
			</tr>
			<?php
			}
			?>
			</table>
			
		</div>
      </div>
    </div>
  </section>
  <!-- end blog section -->


<?php include("footer.php");?>