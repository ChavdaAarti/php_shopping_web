<?php
include("connect.php");

$user_id=$_GET['user_id'];
$q="delete from user_master_tbl where user_id='$user_id'";
$i=mysqli_query($con,$q);
if($i==1)
{
	header("location:user_master_view.php");
}
else
{
	echo "not deleted...";
}
?>