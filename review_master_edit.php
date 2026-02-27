<?php 
include("header.php");
include("connect.php");
?> 
<?php
	$review_id=$_GET["review_id"];
	$q1="select * from review_master_tbl where review_id=$review_id";
	$res1=mysqli_query($con,$q1);
?>
<section class="contact_section  long_section">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="form_container">
            <div class="heading_container">
              <h2>
                Review
              </h2>
            </div>
            <form action="review_master_edit_code.php" method="post" enctype="multipart/form-data">
              <div>
			  <?php
				while($row1=mysqli_fetch_row($res1))
				{
			  ?>
			    <input type="hidden" value="<?php print $row1[0]?>" placeholder="Review Id" name="review_id"/>
			    
				<label>Product Id</label>
				<select type="number" value="<?php print $row1[1]?>" placeholder="Product Id" name="prod_id">
				<?php 
				include("connect.php");
				$q="select * from product_master_tbl";
				$res=mysqli_query($con,$q);
				while($row=mysqli_fetch_row($res))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[1];?></option>
				<?php
				}
				?>
				</select>
                
                <input type="text" value="<?php print $row1[2]?>" placeholder="Review msg" name="review_msg"/>
			    <input type="Date" value="<?php print $row1[3]?>" placeholder="Review Date" name="review_date"/>
				<label>User Id</label>
				<select type="number" value="<?php print $row1[4]?>" placeholder="User Id" name="user_id">
				<?php 
				include("connect.php");
				$q2="select * from user_master_tbl";
				$res2=mysqli_query($con,$q2);
				while($row=mysqli_fetch_row($res2))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[1];?></option>
				<?php
				}
				?>
				</select>
			    <img src="<?php print $row1[5]?>" width="100" height="100">
			    <input type="file" name="review_photo"placeholder="Select Photo" />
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

<?php include("footer.php");?>