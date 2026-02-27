<?php 
include("header.php");
include("connect.php");
?> 
<?php
	$order_id=$_GET["order_id"];
	$q="select * from order_master_tbl where order_id=$order_id";
	$res=mysqli_query($con,$q);
?>
<section class="contact_section  long_section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 py-5 px-md-5">
          <div class="form_container">
            <div class="heading_container">
              <h2>
                Order
              </h2>
            </div>
            <form action="order_master_edit_code.php" method="post" enctype="multipart/form-data">
              <div>
			  <?php
				while($row=mysqli_fetch_row($res))
				{
			  ?>
			    <input type="hidden" value="<?php print $row[0]?>" placeholder="Order Id" name="order_id"/>
			    <label> User Id </label>
				<select type="number" value="<?php print $row[1]?>" placeholder="User Id" name="user_id">
				<?php 
				include("connect.php");
				$q="select * from user_master_tbl";
				$res=mysqli_query($con,$q);
				while($row=mysqli_fetch_row($res))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[0];?></option>
				<?php
				}
				?>
				</select>
				<br><label>Product Id</label>
				<select type="number" value="<?php print $row[2]?>" placeholder="Product Id" name="prod_id">
				<?php 
				include("connect.php");
				$q="select * from product_master_tbl";
				$res=mysqli_query($con,$q);
				while($row=mysqli_fetch_row($res))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[0];?></option>
				<?php
				}
				?>
				</select>
               
			    <input type="text" value="<?php print $row[3]?>" placeholder="order qty" name="order_qty"/>
			    <input type="number" value="<?php print $row[4]?>" placeholder="Total amount" name="total_amt"/>
			    <input type="date" value="<?php print $row[5]?>" placeholder="Order Date" name="order_date"/>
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