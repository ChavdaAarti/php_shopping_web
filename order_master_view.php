<?php include("admin_header.php");?>
   <!-- blog section -->
  <section class="blog_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
			Order Detail
        </h2>
      </div>
      <div class="row">
        <div class="col-md-12">
           <table class="table table-striped">
			<tr>
			<th>Order Id</th>
			<th>User Name</th>
			<th>Product Name</th>
			<th>Order Qulity</th>
			<th>Total Amount</th>
			<th>Order Date</th>
			<!--<th>Edit</th>-->
			<th>Delete</th>
			</tr>
			<?php 
			include("connect.php");
			$q="select * from order_master_tbl";
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_array($res))
			{
			?>
			<tr>
			<td><?php print $row[0];?></td>
			<td>
			<?php 
			$user_id=$row[1];
			$q1="select * from user_master_tbl where user_id=$user_id";
			$res1=mysqli_query($con,$q1);
			while($row1=mysqli_fetch_row($res1))
			{
				print $row1[1];
			}
			?>
			</td>
			<td>
			<?php 
			$prod_id=$row[2];
			$q1="select * from product_master_tbl where prod_id=$prod_id";
			$res1=mysqli_query($con,$q1);
			while($row1=mysqli_fetch_row($res1))
			{
				print $row1[1];
			}
			?>
			</td>
			<td><?php print $row[3];?></td>
			<td><?php print $row[4];?></td>
			<td><?php print $row[5];?></td>
			<!--<td><a href="order_master_edit.php?order_id=<?php print $row[0];?>"><input type="button" value="Edit" class="btn btn-success"></td>
			-->
			<td><a href="order_master_delete_code.php?order_id=<?php print $row[0];?>"><input type="button" value="Delete" class="btn btn-danger"></td>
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