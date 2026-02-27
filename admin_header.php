<?php
	session_start();
	if($_SESSION['username']=="")
	{
		header("location:login.php");
	}
?>
<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <link rel="icon" href="images/fevicon.png" type="image/gif" />
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title>musical Instrument</title>


  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet" />

  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />

</head>

<body>

  <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section long_section px-0">
      <nav class="navbar navbar-expand-lg custom_nav-container" style="background-color:#FFF8E7">
        <a class="navbar-brand" href="index.html">
          <span>
           <img src="images/logo.png" alt="wesite logo" width="200">
          </span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class=""> </span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <div class="d-flex mx-auto flex-column flex-lg-row align-items-center">
            <ul class="navbar-nav  ">
              <li class="nav-item">
                <a class="nav-link" href="admin_home.php">Home<span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="category_view.php">Category</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="sub_category_view.php">Sub Category</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="brand_view.php">Brand</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="product_master_view.php">Product</a>
              </li>
			  <li class="nav-item">
                <a class="nav-link" href="order_master_view.php">order</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="user_master_view.php">User</a>
              </li>
				<li class="nav-item">
                <a class="nav-link" href="review_master_view.php">Review</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="logout.php" >log Out</a>
              </li>
            
            </ul>
          </div>
          <div class="quote_btn-container">
           <!-- <a href="">
              <span>
                Login
              </span>
              <i class="fa fa-user" aria-hidden="true"></i>
            </a>-->
            <form class="form-inline">
              <button class="btn  my-2 my-sm-0 nav_search-btn" type="submit">
                <i class="fa fa-search" aria-hidden="true"></i>
              </button>
            </form>
          </div>
        </div>
      </nav>
    </header>
    <!-- end header section -->
