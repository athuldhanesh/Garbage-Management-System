<!-- <!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
	<div>
		<div>
			
		</div>
	<a href='/admin/route'>Manage Route</a>
	<a href='/admin/vehicle'>Manage vehicles</a>
	<a href='/admin/fare'>Manage Fare</a>
	<a href='/admin/viewavailable'>View Waste</a>
	<a href='/admin/viewpayment'>View Payments</a>
	<a href='/admin/customwaste'>View Custom Waste</a>
	<a href='/admin/reportedwaste'>View Reported Waste Disposal</a>
	<a href='/'>Logout</a> -->


	<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->

<?php include 'connection.php';
extract($_GET); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Garbage Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Waste Dumping Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
SmartPhone Compatible web template, free WebDesigns for Nokia, Samsung, LG, Sony Ericsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Custom Theme files -->
<link href="css/bootstrap.css" type="text/css" rel="stylesheet" media="all">
<link href="css/style.css" type="text/css" rel="stylesheet" media="all">   
<link href="css/slider.css" type="text/css" rel="stylesheet" media="all"> 
<link rel="stylesheet" href="css/owl.carousel.css" type="text/css" media="all">
<link href="css/easy-responsive-tabs.css" rel='stylesheet' type='text/css'/>
<link href='css/simplelightbox.min.css' rel='stylesheet' type='text/css'>   
<!-- //Custom Theme files -->
<!-- font-awesome icons -->
<link href="css/font-awesome.css" rel="stylesheet"> 
<!-- //font-awesome icons -->
<!-- web-fonts --> 
<link href="//fonts.googleapis.com/css?family=Montserrat:200,300,300i,400,400i,500,500i,600,600i,700,700i,800" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=Lato:100i,300,300i,400,400i,700" rel="stylesheet">
<!-- //web-fonts -->
</head>
<body>
	<!-- banner -->
	<div class="banner" id="home"> 
		<div class="cd-radial-slider-wrapper"> 
		   <div class="top_header">
		  		<nav class="navbar navbar-default">
						<div class="navbar-header navbar-left">
							<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
								<span class="sr-only">Toggle navigation</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
							<h1><a class="navbar-brand" href="vehiclehome.php"><span>Garbage </span> <i> Management</i></a></h1>
						</div>
						<!-- Collect the nav links, forms, and other content for toggling -->
						<div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
							<nav class="link-effect-2" id="link-effect-2">
								<ul class="nav navbar-nav">
								<!-- 	<li class="active"><a href="/" class="scroll"> <span data-hover="Home">Home</span></a></li> -->
									<li><a href="vehiclehome.php"><b>Home</b></a></li>
									 <!-- <li><a href="" class="scroll" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><span data-hover="Manage Details"> Manage</span> <span class="caret"></span></a>
										<ul class="dropdown-menu">
											<li><a href="adminmanageroutes.php"></a></li>
											<li><a href="adminmanagevehicle.php">Manage Vehicle</a></li>
											<li><a href="adminmanagefare.php">Manage Fare</a></li>
											
										</ul>
							</li>  -->
							 <li><a href="" class="scroll" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> <span data-hover="ViewDetails"> View Details <span class="caret"></span></a>
										<ul class="dropdown-menu">
											<li><a href="vehicleviewassignedroutes.php">Assigned Routes</a></li>
											<li><a href="vehicleviewcustomersintheroute.php">Customers</a></li>
											<li><a href="vehicleviewactivewaste.php">Active Waste</a></li>
											<li><a href="vehicleviewreportedwaste.php">Reported Waste</a></li>
											<li><a href="vehicleviewcustomizedwaste.php">Customized Waste</a></li>
											
										</ul>
							</li> 
							<li><a href="login.php"><b>Logout</b></a></li>


								</ul>
						
						</div>
						
						<!-- 
						cd-search -->
						<!-- <div>
									<div class="cd-main-header">
										<ul class="cd-header-buttons">
											<li><a class="cd-search-trigger" href="#cd-search"> <span></span></a></li>
										</ul>  --><!--  cd-header-buttons -->
									<!-- </div>  
									<div id="cd-search" class="cd-search agileinfo">
										<form action="#" method="post">
											<input name="Search" type="search" placeholder="Click enter after typing...">
										</form>
									</div> 
						</div> -->
									<!-- //cd-search -->
					</nav>

		   </div>
		   <ul class="cd-radial-slider" data-radius1="60" data-radius2="1364" data-centerx1="110" data-centerx2="1290">
				
			
