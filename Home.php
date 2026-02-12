<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Home</title>
	
	<style>
		body{
  			background-repeat: no-repeat;
  			background-attachment: fixed;  
  			background-size: cover;
		}
		
			.card-deck
		{
			padding-left: 5%;
			padding-right: 5%;
		}
		
		.card-body{
			background: #000000;
			color: #FFFFFF;
		}
		
		footer{ 
			background-image: url("Images/013.jpg");
			padding: 50px 0 30px 0;
			background-size: cover;
			color: #FFFFFF;
			
		}
		
		.footer-links a{
			font-size: 18px;
			display: inline-block;
			line-height: 1;
			margin-right: 4px;
			border-radius: 50%;
			text-align: center;
			transition: 0.3s;
			color: #FFFFFF
			
		}
		
		.footer-links a:hover{
			color: #FFFFFF;
		}
		
		.footer-links ul{
			list-style: none;
		}
		
	</style>
	
</head>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
	<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
	

<body background="Images/040.jpeg">
	
	<?php include('Nav.php'); ?>
	<br/>
	
	<div class="content">
	<center><img src="Images/logo2.png" width="20%" height="20%" ></center>
		<br/>
		<h1 align="center"><font color="#000000" face="Trajan Pro" size="+15"><b>Book Shop</b></font></h1>
		<h2 align="center"><font face="Trajan Pro" color="#000000"><b>There is no friend as loyal as a book....</b></font></h2> 
		
		<div id="carouselIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselIndicators" data-slide-to="1"></li>
    <li data-target="#carouselIndicators" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner" align="center">
    <div class="carousel-item active">	
      <img class="d-block w-50" src="Images/cart/043.jpg" alt="First slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-50" src="Images/cart/020.jpg" alt="Second slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-50" src="Images/cart/039.jpg" alt="Third slide">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
		</div>
		
		<br/>
		
<div class="card-deck"  style="width: 100%">
	
			  <div class="card">
				<img class="card-img-top" src="Images/cart/021.jpg" alt="Card image cap">
				<div class="card-body">
				  <h5 class="card-title">Cartoons</h5>
				  <p class="card-text">Published: 3 August 2021 / Imprint: Puffin Format: Paperback / Pages: 448 / Categories: Fiction & true stories </p>
				</div>
				<div class="card-footer">
					<center><a href="Order Now.php" class="btn">View More</a></center>
				</div>
			  </div>
			
		  <div class="card">
			<img class="card-img-top" src="Images/cart/022.jpg" alt="Card image cap ">
			<div class="card-body">
			  <h5 class="card-title">Ghost</h5>
			  <p class="card-text"> Publisher:	D. R. Thorne / Publication date: 11/24/2017 / Series:Dusky Anne Wild Novels </p>
			</div>
			<div class="card-footer">
				<center><a href="Order Now.php" class="btn">View More</a></center>
			</div>
		  </div>
			
		  <div class="card">
			<img class="card-img-top" src="Images/cart/023.jpg" alt="Card image cap">
			<div class="card-body">
			  <h5 class="card-title">Adventure</h5>
			  <p class="card-text">Publisher: Independently published / Publication date: 10/01/2023 / Series: A Dream of Light & Shadow / Pages: 498 </p>
			</div>
			<div class="card-footer">
			  <center><a href="Order Now.php" class="btn">View More</a></center>
			</div>
		  </div>
	
</div>
		
	</div>
	
	<br/>
	
	<footer id="footer">
		<div class="footer-top">
			<div class="container">
				<div class="row">
					<div class="col-lg-4 col-md-6 footer-info">
						<h3><font color="#FFFFFF" face="Trajan Pro" size="3"><b>SONOMO Bookshop</b></font></h3>
						<img src="Images/logo2.png" width="50%" height="50%"> 
						<p><font color="#FFFFFF" face="Trajan Pro" size="3"><b>There is no friend as loyal as a book....</b></font></p>
					</div>
					
					<div class="col-lg-2 col-md-6 footer-links">
						<ul>	
						<li><a href="Home.php">Home</a></li>
						<li><a href="About Us.php">About Us</a></li>
						<li><a href="Contact Us.php">Contact Us</a></li>
						<li><a href="#">Cart</a></li>
						<li><a href="LogIn.php">LogIn/SignUp</a></li>
						<li><a href="Order Now.php">Order Now</a></li>
						</ul>
					</div>
					
					<div class="col-lg-3 col-md-6 footer-contact">
						
						<h3><font color="#FFFFFF" face="Trajan Pro" size="4"><b>Contact Us</b></font></h3>
						<p><font face="Trajan Pro"><b>78/122/A,<br/>Dehiwala, <br/>Mount Lavinia<br/>10350<br/> Tel : +94724380859<br/>Email : madushanlasindu5@gmail.com</b></font></p>
						
					</div>
					
					<div class="col-lg-3 col-md-6 footer-social">
						
						<h3><font color="#FFFFFF" face="Trajan Pro" size="4"><b>Find Us On</b></font></h3>
						
						<a href="https://web.facebook.com/profile.php?id=100088895463924" ><img src="Images/facebook.png" width="40" height="40" /> </a>
						<a href="https://www.instagram.com/two_sixteen_/"><img src="Images/instagram.png" width="40" height="40" /></a>
						<a href=""><img src="Images/twitter_PNG28.png" width="40" height="40" /></a>
						
					</div>
					
				</div>
			</div>
		</div>
	</footer>
	
	<script type="text/javascript" src="Scripts/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="Scripts/bootstrap.min.js"></script>
	
</body>
</html>
