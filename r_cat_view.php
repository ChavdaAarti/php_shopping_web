<?php include("r_header.php");
 include("connect.php"); ?>
<!-- section -->
  <section class="furniture_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2 style="text-align:center;">
           Category
        </h2>
      </div>
      <div class="row">
			<?php
			$q="select * from category_tbl";
			$res=mysqli_query($con,$q);
			while($row=mysqli_fetch_row($res))
			{
			?>
        <div class="col-md-6 col-lg-4">
          <div class="box">
		  
            <a href="r_subcat_view.php?cat_id=<?php print $row[0];?>">
			<div class="img-box">
            <img src="<?php print $row[3];?>" height="300" width="300">
            </div></a>
            <div class="detail-box">
              <h5>
                <a><?php print $row[1];?></a>
              </h5>
             <!-- <div class="price_box">
                <h6 class="price_heading">
                  <span>$</span> 100.00
                </h6>
                <a href="">
                  Buy Now
                </a>
              </div>-->
            </div>
          </div>
        </div>
		<?php 
			}
		?>
      </div>
    </div>
  </section>

  <!-- end  section -->
<?php include("footer.php"); ?>
