<?php
include("connect.php");
$prod_id=$_POST['prod_id'];
$review_msg=$_POST['review_msg'];
$review_date=date("d/m/y");
$user_id=$_POST['user_id'];
$review_photo="review_photo/".$_FILES['review_photo']['name'];

move_uploaded_file($_FILES['review_photo']['tmp_name'],$review_photo);
$q="INSERT INTO review_master_tbl(prod_id,review_msg,review_date,user_id,review_photo) VALUES ('$prod_id','$review_msg','$review_date','$user_id','$review_photo')";
$i=mysqli_query($con,$q);

if($i==1)
{
	header("location:r_product_detail.php?prod_id=$prod_id");
}
else
{
	echo "record not inserted...";
}
?>