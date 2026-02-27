<?php include("admin_header.php");?>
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
            <form action="sub_category_code.php" method="post" enctype="multipart/form-data">
              <div>
			    <label>Sub Category Name</label>
                <input type="text" placeholder="Sub Category Name" name="sub_cat_name"/>
				<label>Sub Category Description</label>
                <input type="text" placeholder="Sub Category Description" name="sub_cat_description"/>
			    <input type="file" name="sub_cat_photo"/>
				<label>Select Category</label>
				<select type="text" placeholder="select Category" name="cat_id">
				<?php 
				include("connect.php");
				$q="select * from category_tbl";
				$res=mysqli_query($con,$q);
				while($row=mysqli_fetch_row($res))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[1];?></option>
				<?php
				}
				?>
				</select>
				
              <div class="btn_box">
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