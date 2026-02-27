<?php
include("connect.php");

$cat_id=$_GET['cat_id'];
$q="delete from category_tbl where cat_id='$cat_id'";
$i=mysqli_query($con,$q);
if($i==1)
{
	header("location:category_view.php");
}
else
{
	echo "not deleted...";
}
?>