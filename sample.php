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
                <input type="text" placeholder="Your Name" name="user_name"/>
              </div>
              <div>
                <input type="number" placeholder="Phone Number" name="user_mobile"/>
              </div>
              <div>
                <input type="email" placeholder="Email" name="user_email" />
              </div>
			  <div>
			    <input type="text"  class="message-box" placeholder="Your Address" name="user_address"/>
			  </div>
			  <div>
			    <input type="text" placeholder="Your City" name="user_city"/>
			  </div>
			  <div>
			    <input type="number" placeholder="Your Pincode" name="user_pincode"/>
			  </div>
		      <div>
			    <input type="password" placeholder="Your Password" name="user_password"/>
			  </div>
			  <div>
			    <input type="file" name="user_photo"/>
			  </div>
			  
              <div>
                <input type="text" class="message-box" placeholder="Message" />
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