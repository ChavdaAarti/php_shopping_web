<?php
include("connect.php");

$order_id=$_POST['order_id'];
$user_id=$_POST['user_id'];
$prod_id=$_POST['prod_id'];
$order_qty=$_POST['order_qty'];
$total_amt=$_POST['total_amt'];
$order_date=$_POST['order_date'];

$q="update order_master_tbl set user_id='$user_id',prod_id='$prod_id',order_qty='$order_qty',total_amt='$total_amt',order_date='$order_date' where order_id='$order_id'";

$i=mysqli_query($con,$q);

if($i==1)
{
	header("location:order_master_view.php");
}
else
{
	echo "record not inserted...";
}
?>