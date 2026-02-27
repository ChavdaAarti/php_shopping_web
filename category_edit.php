<?php 
include("admin_header.php");
include("connect.php");
?> 
<?php
	$cat_id=$_GET["cat_id"];
	$q="select * from category_tbl where cat_id=$cat_id";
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
                Category
              </h2>
            </div>
            <form action="category_edit_code.php" method="post" enctype="multipart/form-data" >
              <div>
			  <?php
				while($row=mysqli_fetch_row($res))
				{
			  ?>
                <input type="hidden" value="<?php print $row[0]?>" name="cat_id"/>
				<label>Category Name</label>
                <input type="text" value="<?php print $row[1]?>" name="cat_name"/>
				<label>Category Description</label>
                <input type="text" value="<?php print $row[2]?>" name="cat_description"/>
				<label>Photo</label>
				<img src="<?php print $row[3]?>" width="100" height="100">
			    <input type="file" name="cat_photo"placeholder="Select Photo" />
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