<?php include("admin_header.php");?>
  <!-- blog section -->
  <section class="blog_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
          Sub Categories
        </h2>
      </div>
      <div class="row">
        <div class="col-md-12">
		<td><a href="sub_category_tbl.php"><input type="button" value="Add sub category" class="btn btn-primary"></td>
          <table class="table table-striped">
			<tr>
			<th>Sub Category Id</th>
			<th>Sub Category Name</th>
			<th>Sub Category Description</th>
			<th>Sub Category photo</th>
			<th>Category Id</th>
			
			<th>Edit</th>
			<th>Delete</th>
			</tr>
			<?php 
			include("connect.php");
			$q="select * from sub_category_tbl";
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_array($res))
			{
			?>
			<tr>
			<td><?php print $row[0];?></td>
			<td><?php print $row[1];?></td>
			<td><?php print $row[2];?></td>
			<td><img src="<?php print $row[3];?>" height="100" width="100"></td>
			<td>
			<?php 
			$cat_id=$row[4];
			$q1="select * from category_tbl where cat_id=$cat_id";
			$res1=mysqli_query($con,$q1);
			while($row1=mysqli_fetch_row($res1))
			{
				print $row1[1];
			}
			?>
			</td>
			<td><a href="sub_category_edit.php?sub_cat_id=<?php print $row[0];?>"><input type="button" value="Edit" class="btn btn-success"></td>
			<td><a href="sub_category_delete_code.php?sub_cat_id=<?php print $row[0];?>"><input type="button" value="Delete" class="btn btn-danger"></td>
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