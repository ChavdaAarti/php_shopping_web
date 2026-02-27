<?php 
include("admin_header.php");
include("connect.php");
?> 
<?php
	$sub_cat_id=$_GET["sub_cat_id"];
	$q="select * from sub_category_tbl where sub_cat_id=$sub_cat_id";
	$res=mysqli_query($con,$q);
?>
 <!-- category section --> 
  <section class="contact_section  long_section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="form_container">
            <div class="heading_container">
              <h2>
                Sub Category
              </h2>
            </div>
            <form action="sub_category_edit_code.php" method="post" enctype="multipart/form-data">
              <div>
			  <?php
				while($row=mysqli_fetch_row($res))
				{
			  ?>
			    
				<input type="hidden" value="<?php print $row[0]?>" placeholder="Sub Category Id" name="sub_cat_id"/>
                <label>Sub Category Name</label>
                <input type="text" value="<?php print $row[1]?>" placeholder="Sub Category Name" name="sub_cat_name"/>
				<label>Sub Category Description</label>
                <input type="text" value="<?php print $row[2]?>" placeholder="Sub Category Description" name="sub_cat_description"/>
			    <label>Select Photo</label>
				<img src="<?php print $row[3]?>" width="100" height="100">
			    <input type="file" name="sub_cat_photo" placeholder="Select Photo" />
				<label>Select Category</label>
				<select type="text" value="<?php print $row[4]?>" placeholder="Category Id" name="cat_id">
				<?php 
				include("connect.php");
				$q1="select * from category_tbl";
				$res1=mysqli_query($con,$q1);
				while($row=mysqli_fetch_row($res1))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[1];?></option>
				<?php
				}
				?>
				</select>
				
              <div class="btn_box">
			   <?php
			  }
			  ?>
                <button>
                  SAVE
                </button>
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-6">
          <div class="map_container">
            <div class="map">
              <div id="googleMap"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end category section -->
 <?php include("footer.php");?>