<?php include("r_header.php");
 include("connect.php"); ?>
 
 <div class="container-fluid">
  <div class="row">
   <div class="col-md-12">
	<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="4"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/slider1.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/slider2.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/slider3.webp" class="d-block w-100" alt="...">
    </div>
	<div class="carousel-item">
      <img src="images/slider4.avif" class="d-block w-100" alt="...">
    </div>
	<div class="carousel-item">
      <img src="images/slider5.webp" class="d-block w-100" alt="...">
    </div>
  </div>
  
</div>
 
   </div>
  </div>
 </div>
 
 
<!-- furniture section -->
  <section class="furniture_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
         Newly arrival instrument
        </h2>
      </div>
      <div class="row">
			<?php
			$q="select * from product_master_tbl order by rand() limit 6";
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
