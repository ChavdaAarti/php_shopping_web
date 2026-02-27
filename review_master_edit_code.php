<?php
include("connect.php");

$review_id=$_POST['review_id'];
$prod_id=$_POST['prod_id'];
$review_msg=$_POST['review_msg'];
$review_date=$_POST['review_date'];
$user_id=$_POST['user_id'];
$review_photo="review_photo/".$_FILES['review_photo']['name'];
move_uploaded_file($_FILES['review_photo']['tmp_name'],$review_photo);

$q="update review_master_tbl set prod_id='$prod_id',review_msg='$review_msg',review_date='$review_date',user_id='$user_id',review_photo='$review_photo' where review_id='$review_id'";

$i=mysqli_query($con,$q);

if($i==1)
{
	header("location:review_master_view.php");
}
else
{
	echo "record not inserted...";
}
?>