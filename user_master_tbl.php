<?php include("header.php");?>
<!-- user section -->
  <section class="contact_section  long_section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="form_container">
            <center><div class="heading_container" >
              <h2>
                 Register Now
              </h2>
            </div></center>
            <form action="user_master_code.php" method="post" enctype="multipart/form-data">
			  <div>
			   <label>Your Name</label>
                <input type="text" placeholder="Your Name" name="user_name"/>
              </div>
              <div>
			    <label>Phone Number</label>
                <input type="number" placeholder="Phone Number" name="user_mobile"/>
              </div>
              <div>
			    <label>Your Email</label>
                <input type="email" placeholder="Email" name="user_email" />
              </div>
			  <div>
			    <label>Your Address</label>
			    <input type="text"  class="message-box" placeholder="Your Address" name="user_address"/>
			  </div>
			  <div>
			    <label>Your City</label>
			    <input type="text" placeholder="Your City" name="user_city"/>
			  </div>
			  <div>
			    <label>Your Pincode</label>
			    <input type="number" placeholder="Your Pincode" name="user_pincode"/>
			  </div>
		      <div>
			    <label>Your Password</label>
			    <input type="password" placeholder="Your Password" name="user_password"/>
			  </div>
			  <div>
			    <label>Select Photo</label>
			    <input type="file" name="user_photo"/>
			  </div>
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
  <!-- end user section -->
<?php include("footer.php");?>