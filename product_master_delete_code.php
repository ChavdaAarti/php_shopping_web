<?php
include("connect.php");

$prod_id=$_GET['prod_id'];
$q="delete from product_master_tbl where prod_id='$prod_id'";
$i=mysqli_query($con,$q);
if($i==1)
{
	header("location:product_master_view.php");
}
else
{
	echo "not deleted...";
}
?>