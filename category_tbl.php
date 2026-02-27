<?php include("admin_header.php");?>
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
            <form action="category_code.php" method="post" enctype="multipart/form-data" >
              <div>
			    <label>Category Name</label>
                <input type="text" placeholder="Category Name" name="cat_name"/>
				<label>Category Description</label>
                <input type="text" placeholder="Category Description" name="cat_description"/>
			    <label>Select Photo</label>
				<input type="file" name="cat_photo"/>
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