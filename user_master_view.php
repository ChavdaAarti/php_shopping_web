<?php include("admin_header.php");?>
<!-- blog section -->
  <section class="blog_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
			User Detail
        </h2>
      </div>
      <div class="row">
        <div class="col-md-12">
           <table class="table table-striped">
			<tr>
			<th>User Id</th>
			<th>User Name</th>
			<th>User Mobile</th>
			<th>User Email</th>
			<th>User address</th>
			<th>User City</th>
			<th>User Pincode</th>
			<th>User Password</th>
			<th>User photo</th>
			<!--<th>Edit</th>-->
			<th>Delete</th>
			</tr>
			<?php 
			include("connect.php");
			$q="select * from user_master_tbl";
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_array($res))
			{
			?>
			<tr>
			<td><?php print $row[0];?></td>
			<td><?php print $row[1];?></td>
			<td><?php print $row[2];?></td>
			<td><?php print $row[3];?></td>
			<td><?php print $row[4];?></td>
			<td><?php print $row[5];?></td>
			<td><?php print $row[6];?></td>
			<td><?php print $row[7];?></td>
			<td><img src="<?php print $row[8];?>" height="100" width="100"></td>
			<!--<td><a href="user_master_edit.php?user_id=<?php print $row[0];?>"><input type="button" value="Edit" class="btn btn-success"></td>
			--><td><a href="user_master_delete_code.php?user_id=<?php print $row[0];?>"><input type="button" value="Delete" class="btn btn-danger"></td>
			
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