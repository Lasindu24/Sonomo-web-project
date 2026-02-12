<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Nav</title>
	
	<style>
		
		.nav-link{
			color: #FFFFFF;
			border: none;
			letter-spacing: 2px;
		}
		
		.nav-link:hover{
			background: #FFFFFF;
			border-bottom: none;
			color: black;
		}
		
		.btn{
			width: 200px;
  			font-size: 18px;
  			padding: 10px;
  			border: none;
  			background: #000;
  			color: #fff;
  			cursor: pointer;
		}
		
		.btn:hover{
			background: #ddd;
  			color: black;
		}
		
	</style>
	
</head>
	
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

	<script type="text/javascript" src="Scripts/jquery-2.1.1.min.js"></script>
	<script type="text/javascript" src="Scripts/bootstrap.min.js"></script>

<body>
	
	<div class="container">
		<nav class="navbar navbar-expand-md navbar-dark bg dark sticky-top">
			
			<button class="navbar-toggler" data-toggle="collapse" data-target="collapse_target"><span class="navbar-toggler-icon"></span></button>
			
			<div class="collapse navbar-collapse" id="collapse_target">
			
			<span class="navbar-text"><font color="#FFFFFF">SONOMO Bookshop</font></span> &nbsp; &nbsp;
			
		<ul class="nav nav-tabs">
		  <li class="nav-item">
			<a class="nav-link" href="Home.php">Home</a>
		  </li>
			
		<li class="nav-item">
			<a class="nav-link" href="About Us.php">About Us</a>
		  </li>

		  <li class="nav-item">
			<a class="nav-link" href="Contact Us.php">Contact Us</a>
		  </li>


		  <li class="nav-item">
			<a class="nav-link" href="inquiries.php">Inquiries</a>
		  </li>
			
		  
			
		<li class="nav-item dropdown">
			<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Books</a>
			<div class="dropdown-menu">
			  <a class="dropdown-item" href="Order Now.php">Mens</a>
			  <a class="dropdown-item" href="Order Now.php">Childrens</a>
			  <a class="dropdown-item" href="Order Now.php">Kids</a>
			</div>
		  </li>
			
		  <li class="nav-item">
			<a class="nav-link" href="#">Cart</a>
		  </li>
			
			<li class="nav-item">
			<a class="nav-link" href="LogIn.php">Login/Sign Up</a>
		  </li>
			
		<li class="nav-item">
			<a class="nav-link" href="Order Now.php">Order Now</a>
		</li>
		</ul>
			</div>
			
	</nav>
	</div>
	
	
</body>
</html>