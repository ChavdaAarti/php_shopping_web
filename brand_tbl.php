<?php include("admin_header.php");?>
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
            <form action="brand_code.php" method="post" enctype="multipart/form-data">
              <div>
			    <label>Brand Name</label>
                <input type="text" placeholder="Brand Name" name="brand_name"/>
				<label>Brand Descreption</label>
                <input type="text" placeholder="Brand Descreption" name="brand_description"/>
				<label>Select Logo</label>
			    <input type="file"  name="brand_logo"/>
                <div class="btn_box">
                <button>
                  SAVE
                </button>
                </div>
              </div>
				
            </form>
		  </div>
        </div>
        <div class="col-md-12">
          <div class="map_container">
            <div class="map">
              <div id="googleMap"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
 <!-- end sub category section -->
 
<?php include("footer.php");?>