<?php include("header.php");?>
 <!-- category section --> 
  <section class="contact_section  long_section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="form_container">
            <div class="heading_container">
              <h2>
                Login
              </h2>
            </div>
            <form action="login_code.php" method="post" >
              <div>
			    <label>Enter Your Email</label>
                <input type="text" placeholder="Enter Your Email" name="username" required data-error="please enter User Name" />
				<label>Enter Password</label>
                <input type="password" placeholder="Enter Password" name="password" required data-error="please enter password" />
			    <select name="usertype" class="form-control">
				<option value="no" >Select User Type</option>
				<option value="admin" >Administrator</option>
				<option value="register">Register User</option>
				</select>
              <div class="btn_box">
                <button>
                  LOGIN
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