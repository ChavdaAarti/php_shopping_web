<?php
include("connect.php");

$user_id=$_POST['user_id'];
$prod_id=$_POST['prod_id'];
$order_qty=$_POST['order_qty'];
$total_amt=$_POST['total_amt'];
$order_date=$_POST['order_date'];
$q="INSERT INTO order_master_tbl(user_id,prod_id,order_qty,total_amt,order_date) VALUES ('$user_id','$prod_id','$order_qty','$total_amt','$order_date')";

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