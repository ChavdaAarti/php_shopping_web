<?php include("r_header.php");
include("connect.php");
?>
 <!-- Start Shop Detail  -->
    <div class="shop-detail-box-main">
        <div class="container">
            <!--<div class="row" style="margin-top:30px;text-align:left;margin-bottom:20px;">-->
			<div class="heading_container" style="margin-top:30px;margin-bottom:20px;" >
			<h2>
				Product Detail
			</h2>
			</div>
			<!--</div>-->
			
			<div class="row">
			
				<?php
				$prod_id=$_GET['prod_id'];
				$q="select * from product_master_tbl where prod_id=$prod_id";
				$res=mysqli_query($con,$q);
				if($row=mysqli_fetch_row($res))
				{					
				?>
                <div class="col-xl-5 col-lg-5 col-md-6">
                 <img src="<?php print $row[3];?>" style="width:100%;height:100%;">   
                </div>
                <div class="col-xl-7 col-lg-7 col-md-6">
                    <div class="single-product-details">
                        <h2><?php print $row[1];?></h2>
                        <h5>Rs.<?php print $row[4];?></h5>
						<h4>Short Description:</h4>
						<p><?php print $row[2];?></p>
						
						<form action="add_to_cart.php" method="post">
						<div class="form-group quantity-box row">
						
							<div class="col-md-7">	
							<input type="hidden" name="prod_id" value="<?php print $prod_id;?>">
							<input type="hidden" name="user_id" value="<?php print $_SESSION['user_id'];?>">
							<input type="hidden" name="prod_price" value="<?php print $row[4];?>">
								<label class="control-label">Quantity</label>
								<input class="form-control" value="0" min="1"  type="number" name="prod_qty">
							</div>
							<div class="col-md-5" style="margin-top:30px;">
								<button type="submit" class="btn btn-primary">Add To Cart</button>
							</div>
						</div>
                  </form>						
                    </div>
                </div>
				<?php
				}
				?>
            </div>
		
			<div >
				<div class="card card-outline-secondary my-4">
					<div class="card-header">
						<h2>Give Reviews</h2>
					</div>
					<div class="card-body">
						<form action="review_master_code.php" method="post" enctype="multipart/form-data">
						<div class="row">
						
						<input type="hidden" name="prod_id" value="<?php print $prod_id;?>"> 
						<input type="hidden" name="user_id" value="<?php print $_SESSION['user_id'];?>"> 
						<div class="col-md-6">
						<textarea required style="height:50px; width:500px;" name="review_msg" class="form-controll" ></textarea>
						</div>
						<div class="col-md-4">
						<input required style="height:50px;" type="file" name="review_photo" class="form-control">
						</div>
						<div class="col-md-2">
						<button type="submit" class="btn btn-primary btn-lg">Submit</button>
						</div>
						</div>
						</form>
					</div>
				</div>
			</div>
				<div >
					<div class="card card-outline-secondary my-4" style="width=100%">
						<div class="card-header">
							<h2>Product Reviews</h2>
						</div>
						<div class="card-body">
						<?php 
						$q="select * from review_master_tbl where prod_id=$prod_id order by review_id desc";
						$res=mysqli_query($con,$q);
						while($row=mysqli_fetch_row($res))
						{
							$user_id=$row[4];
							$q1="select * from user_master_tbl where user_id=$user_id";
							$res1=mysqli_query($con,$q1);
							if($row1=mysqli_fetch_row($res1))
							{
								$user_name=$row[1];
							
						?>
						<div class="media mb-3">
						<div class="mr-2 col-md-4">
						<img class="rounded-circle border p-1" src="<?php print $row[5];?>" height="100" width="100">
						</div>
						<div class="media-body col-md-8">
						<p><?php print $row[2];?></p>
						<small class="text-muted">Posted by<?php print $row1[1];?>on<?php print $row[3];?></small>
						
						</div>
						</div>
						<hr>
						<?php
							}
						}
						?>
					</div>				  
				</div>
			</div>
		</div>
    </div>
    <!-- End Cart -->

<?php include("footer.php");?>