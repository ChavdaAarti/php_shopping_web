<?php include("r_header.php");
 include("connect.php"); ?>
<!-- furniture section -->
  <section class="furniture_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
          Music instrument
        </h2>
      </div>
      <div class="row">
			<?php
			if(isset($_GET['cat_id'])&&isset($_GET['sub_cat_id']))
			{
				$sub_cat_id=$_GET["sub_cat_id"];
				$cat_id=$_GET["cat_id"];
				$q="select * from product_master_tbl where sub_cat_id=$sub_cat_id and cat_id=$cat_id";
			}
			else
			{
				$brand_id=$_GET["brand_id"];
				$q="select * from product_master_tbl where brand_id=$brand_id";
			}
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_row($res))
			{
			?>
        <div class="col-md-6 col-lg-4">
          <div class="box">
         	<div class="img-box">
			 <a href="r_product_detail.php?prod_id=<?php print $row[0];?>"><img src="<?php print $row[3];?>"width="300" height="300"></a>
            </div>

            <div class="detail-box">
              <h5>
                 <a><?php print $row[1];?> </a>
              </h5>
              <div class="price_box">
               <!-- <h6 class="price_heading">
                  <span>$</span> 100.00
                </h6>
                <a href="">
                  Buy Now
                </a>-->
              </div>
            </div>
          </div>
        </div>
		<?php 
			}
		?>
      </div>
    </div>
  </section>
  <!-- end furniture section -->
<?php include("footer.php"); ?>
