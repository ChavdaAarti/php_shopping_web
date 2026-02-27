<?php include("admin_header.php");?>

 <!-- blog section -->
  <section class="blog_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2 class="fw-bold mb-4">
			category Detail
        </h2>
      </div>
      <div class="row">
        <div class="col-md-12">
		<td><a href="category_tbl.php"><input type="button" value="Add category" class="btn btn-primary"></td>
           <table class="table table-striped">
			<tr>
			<th>Category Id</th>
			<th>Category Name</th>
			<th>Category Description</th>
			<th>Category Photo</th>
			<th>Edit</th>
			<th>Delete</th>
			
			<?php 
			include("connect.php");
			$q="select * from category_tbl";
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_array($res))
			{
			?>
			<tr>
			<td><?php print $row[0];?></td>
			<td><?php print $row[1];?></td>
			<td><?php print $row[2];?></td>
			<td><img src="<?php print $row[3];?>" class="img-thumbnail" width="100"></td>
			<td><a href="category_edit.php?cat_id=<?php print $row[0];?>"><input type="button" value="Edit" class="btn btn-success"></a></td>
			<td><a href="category_delete_code.php?cat_id=<?php print $row[0];?>"><input type="button" value="Delete" class="btn btn-danger"></td>
			
			<?php
			}
			?>
			</table>	
		</div>
      </div>
    </div>
  </section>
  <!-- end blog section -->
<<?php include("footer.php");?>