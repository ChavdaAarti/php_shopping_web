<?php 
include("header.php");
include("connect.php");
?> 
<?php
	$user_id=$_GET["user_id"];
	$q="select * from user_master_tbl where user_id=$user_id";
	$res=mysqli_query($con,$q);
?>
<!-- user section -->
  <section class="contact_section  long_section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="form_container">
            <center><div class="heading_container" >
              <h2>
                 user detail
              </h2>
            </div></center>
            <form action="user_master_edit_code.php" method="post" enctype="multipart/form-data">
			  <?php
			  while($row=mysqli_fetch_row($res))
				{
			  ?>
			  <div>
                <input type="hidden" value="<?php print $row[0]?>"  name="user_id"/>
              </div>
			  <div>
			  <label>Your Name</label>
                <input type="text" value="<?php print $row[1]?>" placeholder="Your Name" name="user_name"/>
              </div>
              <div>
			   <label>Phone Number</label>
                <input type="number" value="<?php print $row[2]?>" placeholder="Phone Number" name="user_mobile"/>
              </div>
              <div>
			   <label>Your Email</label>
                <input type="email" value="<?php print $row[3]?>" placeholder="Email" name="user_email" />
              </div>
			  <div>
			   <label>Your Address</label>
			    <input type="text"  class="message-box" value="<?php print $row[4]?>" placeholder="Your Address" name="user_address"/>
			  </div>
			  <div>
			   <label>Your City</label>
			    <input type="text" value="<?php print $row[5]?>" placeholder="Your City" name="user_city"/>
			  </div>
			  <div>
			   <label>Your Pincode</label>
			    <input type="number" value="<?php print $row[6]?>" placeholder="Your Pincode" name="user_pincode"/>
			  </div>
		      <div>
			   <label>Your Password</label>
			    <input type="password" value="<?php print $row[7]?>" placeholder="Your Password" name="user_password"/>
			  </div>
			  <div>
			   <label>Photo</label>
			     <img src="<?php print $row[8]?>" width="100" height="100">
			    <input type="file" name="user_photo" placeholder="Select Photo" />
			  </div>
			  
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
  <!-- end user section -->
<?php include("footer.php");?>