<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>SignUp</title>
	
<?php include('Function.php')?>
	
	<style>
		
		.bg{
			background-image: url("Images/018.jpg");
			background-repeat: no-repeat;
			background-size: cover;
			background-attachment: fixed;
		}
		
		.containersign{
			max-width: 450px;
			border-radius: 20px;
			margin: auto;
			background:rgba(0,0,0,0.8);
			box-sizing: border-box;
			padding: 40px;
			color: #FFFFFF;
			margin-top: 100px;
			font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", "serif";
		}
		
		input[type=text], input[type=date], input[type=email], input[type=password]
		{
			width:100%;
			box-sizing:border-box;
			padding:12px 5px;
			background:rgba(0,0,0,0.10);
			outline:none;
			border:none;
			border-bottom:1px dotted #fff;
			color:#fff;
			border-radius:5px;
			margin:5px;
			font-weight:bold;
		}
		
		input[type=submit]
		{
			border: none;
			outline: none;
			height: 40px;
			background: #FFFFFF;
			color: #000000;
			font-size: 18px;
			border-radius: 20px;
		}
		
		input[type=submit]:hover{
			cursor: pointer;
			background: #ffc107;
			color: #000000;
		}
		
		footer{ 
			background-image: url("Images/013.jpg");
			padding: 60px 0 30px 0;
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


<body class="bg">
	
	<?php include('Nav.php'); ?>
	
	<div class="sign">
		
		<div class="containersign mt-5">
  <h2 align="center"> Sign Up </h2>
     <form method="POST" class="form-horizontal" enctype="multipart/form-data">
		 
		 <form method="post" action="Signup.php">
		 
		 <br/>
			 
        <input type="text" name="surname" placeholder="Surname" value="<?php echo $surname; ?>">
		 
        <input type="text" name="first_name" placeholder="First Name" value="<?php echo $first_name; ?>">
		 
        <input type="text" name="address" placeholder="Address" value="<?php echo $address; ?>">
		 
        <input type="text" name="city" placeholder="City" value="<?php echo $city; ?>">
		 
        <input type="text" name="zip_code" placeholder="Zip Code" value="<?php echo $zip_code; ?>">
		 
        <input type="text" name="country" placeholder="Country" value="<?php echo $country; ?>">
		 
        <input type="date" name="birth_date" placeholder="Date Of Birth" value="<?php echo $birth_date; ?>">
		 
        <input type="text" name="contact_no" placeholder="Contact" value="<?php echo $contact_no; ?>">
		 
        <input type="email" name="email" placeholder="Email" value="<?php echo $email; ?>">
		 
        <input type="password" name="password" placeholder="Password" value="<?php echo $password; ?>">
		 
        <input name="submit" value="Sign Up" type="submit" class="btn btn-info form-control" >
        <br/>
        <br/>
        <p align="center"> If you Already have an Account <a href="LogIn.php">&nbsp; Sign in Here </a></p>
     </form>
		 
		 <?php echo display_error(); ?>
		 
</div>
		
		<br/>
		<br/>
		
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