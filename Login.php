<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Log In</title>
	
	<?php include('Function.php')?>

	<style>
		
		.bg{
			background-image: url("Images/048.png");
			background-repeat: no-repeat;
			background-size: cover;
			background-attachment: fixed;
		}
		
		.login{
			width: 320px;
			height: 420px;
			background: #000;
			color: #fff;
			top: 88%;
			left: 50%;
			position: absolute;
			transform: translate(-50%, -50%);
			box-sizing: border-box;
			padding: 70px 30px;
			border-radius: 10px;
		}
		
		.avtr{
			width: 100px;
			height: 100px;
			border-radius: 50%;
			position: absolute;
			top: -50px;
			left: calc(50% - 50px);
		}
		
		.login h1{
			margin: 0;
			padding: 0 0 20px;
			text-align: center;
			font-size: 22px;
			font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", "serif";
		}
		
		.login p{
			margin: 0;
			padding: 0;
			font-weight: bold;
		}
		
		.login input{
			width: 100%;
			margin-bottom: 20px;
		}
		
		.login input[type="text"], input[type="password"]{
			border: none;
			border-bottom: 1px solid #fff;
			background: transparent;
			outline: none;
			height: 40px;
			color: #fff;
			font-size: 16px;
		}
		
		.login input[type="submit"]{
			border: none;
			outline: none;
			height: 40px;
			background: #FFFFFF;
			color: #000000;
			font-size: 18px;
			border-radius: 20px;
		}
		
		.login input[type="submit"]:hover{
			cursor: pointer;
			background: #ffc107;
			color: #000000;
		}
		
		.login a{
			text-decoration: none;
			font-size: 12px;
			line-height: 20px;
			color: darkgray;
		}
		
		footer{ 
			background-image: url("Images/013.jpg");
			padding: 60px 0 30px 0;
			background-size: cover;
			color: #FFFFFF;
			margin-top: 35%;
			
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

<body class="bg">
	
	<?php include('Nav.php'); ?>
	
	<br/>
	<div>
	<h1 align="center"><font color="#FFFFFF" face="Trajan Pro" size="20"><b>Log In</b></font></h1>
		<h2 align="center"><font color="#FFFFFF" face="Trajan Pro">WE OFFER AMAZING OFFERS AND DISCOUNTS TO CUSTOMERS THAT ARE ALREADY SIGNED UP WITH US</font></h2>
	</div>
	<br/>
	
	<div class="login">
		
	<img src="Images/avatar5.png" class="avtr">
		
		<h1>Login Here</h1>
		
		<form method="post" action="LogIn.php">
			
			<p>User Name</p>
			<input type="text" name="email" placeholder="User Name">
			
			<p>Password</p>
			<input type="password" name="password" placeholder="Password">
			
			<input type="submit" name="login" value="Login">
			
			<a href="Signup.php">Click Here To Create an Account</a>
			
			<?php  echo display_error(); ?>
			
		</form>
		
	</div>
	
	<div class="ftr">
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
	</div>
	
</body>
</html>