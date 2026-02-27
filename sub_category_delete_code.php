<?php
include("connect.php");

$sub_cat_id=$_GET['sub_cat_id'];
$q="delete from sub_category_tbl where sub_cat_id='$sub_cat_id'";
$i=mysqli_query($con,$q);
if($i==1)
{
	header("location:sub_category_view.php");
}
else
{
	echo "not deleted...";
}
?>