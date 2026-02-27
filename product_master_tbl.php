<?php include("admin_header.php");?>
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
            <form action="product_master_code.php" method="post" enctype="multipart/form-data">
              <div>
			    <label>Product Name</label>
                <input type="text" placeholder="Product Name" name="prod_name"/>
				<label>Product Discription</label>
                <input type="text" placeholder="Product Discription" name="prod_description"/>
				<label>Select Photo</label>
                <input type="file" name="prod_photo"/>
				<label>Product Price</label>
                <input type="number" placeholder="Product Price" name="prod_price"/>
				<label>Select Category</label>
				<select type="number" placeholder="Category Id" name="cat_id">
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