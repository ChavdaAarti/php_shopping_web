<?php include("header.php");?>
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
            <form action="order_master_code.php" method="post" enctype="multipart/form-data">
              <div>
			    <label> User Id </label>
				<select type="number" placeholder="User Id" name="user_id">
				<?php 
				include("connect.php");
				$q="select * from user_master_tbl";
				$res=mysqli_query($con,$q);
				while($row=mysqli_fetch_row($res))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[1];?></option>
				<?php
				}
				?>
				</select>
				<br><label>Product Id</label>
				<select type="number" placeholder="Product Id" name="prod_id">
				<?php 
				include("connect.php");
				$q2="select * from product_master_tbl";
				$res2=mysqli_query($con,$q2);
				while($row=mysqli_fetch_row($res2))
				{
				?>
					<option value="<?php print $row[0];?>"><?php print $row[1];?></option>
				<?php
				}
				?>
				</select>
                <input type="text" placeholder="Order Qty" name="order_qty"/>
			    <input type="number" placeholder="Total amount" name="total_amt"/>
			    <input type="date" placeholder="Order Date" name="order_date"/>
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

<?php include("footer.php");?>