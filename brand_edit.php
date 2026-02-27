<?php 
include("admin_header.php");
include("connect.php");
?> 
<?php
	$brand_id=$_GET["brand_id"];
	$q="select * from brand_tbl where brand_id=$brand_id";
	$res=mysqli_query($con,$q);
?>
<!-- section --> 
<section class="contact_section  long_section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="form_container">
            <div class="heading_container">
              <h2>
                Brand
              </h2>
            </div>
            <form action="brand_edit_code.php" method="post" enctype="multipart/form-data">
              <div>
			  <?php
				while($row=mysqli_fetch_row($res))
				{
			  ?>
                <input type="hidden" value="<?php print $row[0]?>" placeholder="Brand id" name="brand_id"/>
				<label>Brand Name</label>
                <input type="text" value="<?php print $row[1]?>" placeholder="Brand Name" name="brand_name"/>
                <label>Brand Descreption</label>
				<input type="text" value="<?php print $row[2]?>" placeholder="Brand Descreption" name="brand_description"/>
				<label>Photo</label>
				<img src="<?php print $row[3]?>" width="100" height="100">
			    <input type="file" name="brand_logo" placeholder="Select Photo" />
                <div class="btn_box">
				<?php
			  }
			  ?>
                <button>
                  SAVE
                </button>
                </div>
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
  
 <!-- end section -->
 
<?php include("footer.php");?>