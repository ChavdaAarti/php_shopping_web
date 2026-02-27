<?php
include("connect.php");

$order_id=$_GET['order_id'];
$q="delete from order_master_tbl where order_id='$order_id'";
$i=mysqli_query($con,$q);
if($i==1)
{
	header("location:order_master_view.php");
}
else
{
	echo "not deleted...";
}
?>