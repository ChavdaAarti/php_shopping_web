<?php
include("connect.php");

$brand_id=$_GET['brand_id'];
$q="delete from brand_tbl where brand_id='$brand_id'";
$i=mysqli_query($con,$q);
if($i==1)
{
	header("location:brand_view.php");
}
else
{
	echo "not deleted...";
}
?>