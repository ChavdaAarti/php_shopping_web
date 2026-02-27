<?php include("r_header.php");
 include("connect.php"); ?>
<!-- furniture section -->
  <section class="furniture_section layout_padding">
    <div class="container">
      <div class="heading_container" style="text-align:center;">
        <h2>
          Sub category
        </h2>
      </div>
      <div class="row">
			<?php
			$cat_id=$_GET["cat_id"];
			$q="select * from sub_category_tbl where cat_id=$cat_id";
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_row($res))
			{
			?>
        <div class="col-md-6 col-lg-4">
          <div class="box">
         	<div class="img-box">
			 <a href="r_product_view.php?sub_cat_id=<?php print $row[0];?>&&cat_id=<?php print $row[4];?>"><img src="<?php print $row[3];?>" width="300" height="300"></a>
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