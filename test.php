<?php include("connect.php"); ?>
<!-- blog section -->
<section class="blog_section layout_padding">
  <div class="container">
    <div class="heading_container">
      <h2>Product Detail</h2>
    </div>
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th>Product Photo</th>
            <th>Sub Category Photo</th>
            <th>Category Photo</th>
          </tr>
          <?php 
          $q = "SELECT t1.prod_photo AS img1, 
                       t2.sub_cat_photo AS img2, 
                       t3.cat_photo AS img3
                FROM product_master_tbl t1
                JOIN sub_category_tbl t2 ON t1.sub_cat_id = t2.sub_cat_id
                JOIN category_tbl t3 ON t1.cat_id = t3.cat_id";
          $res = mysqli_query($con, $q);
          while($row = mysqli_fetch_array($res)) {
          ?>
          <tr>
            <td><img src="<?php echo $row['img1']; ?>" height="100" width="100"></td>
            <td><img src="<?php echo $row['img2']; ?>" height="100" width="100"></td>
            <td><img src="<?php echo $row['img3']; ?>" height="100" width="100"></td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>
</section>
<!-- end blog section -->
