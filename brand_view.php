<?php include("admin_header.php");?>
<!-- blog section -->
  <section class="blog_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
			Brand Detail
        </h2>
      </div>
      <div class="row">
        <div class="col-md-12">
		<a href="brand_tbl.php"><input type="button" value="Add Brand" class="btn btn-primary"></a>
        
           <table class="table table-striped">
			<tr>
			<th>Brand Id</th>
			<th>Brand Name</th>
			<th>Brand Description</th>
			<th>Brand Logo</th>
			<th>Edit</th>
			<th>Delete</th>
			</tr>
			<?php 
			include("connect.php");
			$q="select * from brand_tbl";
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_array($res))
			{
			?>
			<tr>
			<td><?php print $row[0];?></td>
			<td><?php print $row[1];?></td>
			<td><?php print $row[2];?></td>
			<td><img src="<?php print $row[3];?>" height="100" width="100"></td>
			<td><a href="brand_edit.php?brand_id=<?php print $row[0];?>"><input type="button" value="Edit" class="btn btn-success"></a></td>
			<td><a href="brand_delete_code.php?brand_id=<?php print $row[0];?>"><input type="button" value="Delete" class="btn btn-danger"></a></td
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