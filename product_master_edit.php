<?php 
include("admin_header.php");
include("connect.php");
?> 
<?php
	$prod_id=$_GET["prod_id"];
	$q="select * from product_master_tbl where prod_id=$prod_id";
	$res=mysqli_query($con,$q);
?>
<!-- product -->
  <section class="contact_section  long_section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="form_container">
            <div class="heading_container">
              <h2>
                Product
              </h2>
            </div>
            <form action="product_master_edit_code.php" method="post" enctype="multipart/form-data">
              <div>
				<?php
				while($row=mysqli_fetch_row($res))
				{
			    ?>
				
				 <input type="hidden" value="<?php print $row[0]?>" placeholder="Product Id" name="prod_id"/>
				<label>Product Name</label>
                <input type="text" value="<?php print $row[1]?>" placeholder="Product Name" name="prod_name"/>
				<label>Product Discription</label>
                <input type="text" value="<?php print $row[2]?>" placeholder="Product Discription" name="prod_description"/>
				<label>Select Photo</label>
                <img src="<?php print $row[3]?>" width="100" height="100">
			    <input type="file" name="prod_photo" placeholder="Select Photo" />
                <input type="number" value="<?php print $row[4]?>" placeholder="Product Price" name="prod_price"/>
				<br><label>Select Category</label>
				<select type="number" value="<?php print $row[5]?>" placeholder="Category Id" name="cat_id">
				<?php 
				include("connect.php");
				$q1="select * from category_tbl";
				$res1=mysqli_query($con,$q1);
				while($row=mysqli_fetch_row($res1))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[1];?></option>
				<?php
				}
				?>
				</select>
                
				<br><label>Select Sub Category</label>
				<select type="number" placeholder="Sub Category Id" name="sub_cat_id">
				<?php 
				include("connect.php");
				$q2="select * from sub_category_tbl";
				$res2=mysqli_query($con,$q2);
				while($row=mysqli_fetch_row($res2))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[1];?></option>
				<?php
				}
				?>
				</select>
				<br><label>Select Brand</label>
				<select type="number" placeholder="Brand Id" name="brand_id">
				<?php 
				include("connect.php");
				$q3="select * from brand_tbl";
				$res3=mysqli_query($con,$q3);
				while($row=mysqli_fetch_row($res3))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[1];?></option>
				<?php
				}
				?>
				</select>
				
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
  
 <!-- end product -->
 <?php include("footer.php");?>