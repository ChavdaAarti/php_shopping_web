<?php include("admin_header.php");?>
   <!-- blog section -->
  <section class="blog_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
			Product Detail
        </h2>
      </div>
      <div class="row">
        <div class="col-md-12">
		<a href="product_master_tbl.php"><input type="button" value="Add Product" class="btn btn-primary">
           <table class="table table-striped">
			<tr>
			<th>Product Id</th>
			<th>Product Name</th>
			<th>Product Description</th>
			<th>Product Photo</th>
			<th>Product Price</th>
			<th>Cetegory Id</th>
			<th>Sub Category Id</th>
			<th>Brand Id</th>
			<th>Edit</th>
			<th>Delete</th>
			</tr>
			<?php 
			include("connect.php");
			$q="select * from product_master_tbl";
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_array($res))
			{
			?>
			<tr>
			<td><?php print $row[0];?></td>
			<td><?php print $row[1];?></td>
			<td><?php print $row[2];?></td>
			<td><img src="<?php print $row[3];?>" height="10" width="100"></td>
			<td><?php print $row[4];?></td>
			<td>
			<?php 
			$cat_id=$row[5];
			$q1="select * from category_tbl where cat_id=$cat_id";
			$res1=mysqli_query($con,$q1);
			while($row1=mysqli_fetch_row($res1))
			{
				print $row1[1];
			}
			?>
			</td>
			
			<td>
			<?php 
			$sub_cat_id=$row[6];
			$q2="select * from sub_category_tbl where sub_cat_id=$sub_cat_id";
			$res2=mysqli_query($con,$q2);
			while($row1=mysqli_fetch_row($res2))
			{
				print $row1[1];
			}
			?>
			</td>
			
			<td>
			<?php 
			$brand_id=$row[7];
			$q3="select * from brand_tbl where brand_id=$brand_id";
			$res3=mysqli_query($con,$q3);
			while($row1=mysqli_fetch_row($res3))
			{
				print $row1[1];
			}
			?>
			</td>
			
			<td><a href="product_master_edit.php?prod_id=<?php print $row[0];?>"><input type="button" value="Edit" class="btn btn-success"></td>
			<td><a href="product_master_delete_code.php?prod_id=<?php print $row[0];?>"><input type="button" value="Delete" class="btn btn-danger"></td>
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