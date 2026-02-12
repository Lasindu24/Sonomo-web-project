<?php
// connect to database

include "Function.php";

$server = "localhost";
$user = "root";
$pass = "";
$database = "sono_project";

$con = new mysqli("localhost","root","","sono_project","3306");

// variable declaration 
$name="";
$email="";
$message="";
$msg="";
$sql="";
$errors   = array(); 
    
// Get feedback    
    if($con){
    
    if(isset($_POST['btnmessage'])){
        
// receive all input values     
     $name=$_POST['fb_name'];
     $email=$_POST['fb_email'];
     $message=$_POST['fb_message'];
     
    if (empty($name)) { 
        array_push($errors, "Firstname is required"); 
    }
    if (empty($email)) { 
        array_push($errors, "Email is required"); 
    }
    if (empty($message)) { 
        array_push($errors, "Password is required"); 
    }
     
     
     $sql="INSERT INTO feedback VALUES ('".$name."','".$email."','".$message."')";
     
// form validation
    
        if(mysqli_query($con,$sql)){
        echo '<script type="text/javascript">alert("Feedback Sent...!")</script>';
    ?>
    <script type="text/javascript">
        window.location.href="Inquiries.php";</script>
     <?php
        }
    }
}else{
    $msg="<div style=color:red;><b>Error :".mysqli_connect_error()."</b></div>";
}
?>
    

    
 <?php
if(isset($_GET['page'])){
    $pageName =$_GET['page'];
    include($pageName. '.php');
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Inquiries</title>

<link rel="stylesheet" href="bootstrap.css"/>
	
	<style>
		
		body{
  			background-repeat: no-repeat;
  			background-attachment: fixed;  
  			background-size: cover;
		}
		
		.btnsend{
			border: none;
			outline: none;
			height: 40px;
			background: #FFFFFF;
			color: #000000;
			font-size: 18px;
			border-radius: 9px;
		}
		
		.btnsend:hover{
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

<body background="Images/048.png">
	
	<?php include('Nav.php'); ?>
	
	<br/>
	
	<div class="content">
		<br/>
		<h1 align="center"><font color="white" face="Trajan Pro" size="+15"><b>Inquiries</b></font></h1>
		<h2  align="center"><font face="Trajan ProS" color="white"><b>Each And every inquiry made by you is very important to us.<br/>
		We may take some time to reply to you back but<br/>never lose hope because your opinion is highly important to us.<br/>
		You make us look better so we can care for you the most.</b></font></h2> 
	</div>
	
	<br/>
	
	<div  style="padding-left: 35%">
<form style="width: 50%; " class="text-center border border-light p-5"  method="post" action="Inquiries.php">

<p style="text-transform: uppercase;" class="h4 mb-4"><font color="#FFFFFF" face="Trajan Pro">Send us feedback</font></p>


<input type="text" name="fb_name" placeholder="Enter Name" value="<?php if(isset($name)) echo $name; ?>" class="form-control mb-4" required>


<input type="email" name="fb_email" class="form-control mb-4" placeholder="Enter Email" value="<?php if(isset($email)) echo $email;?>" required>


<div class="form-group" style="border-radius: 5%">
    <textarea class="form-control"  name="fb_message" placeholder="Enter Message" value="<?php if(isset($message))echo$message;?>" required ></textarea>
</div>


<?php echo $msg;?>
        <input class="btnsend" type="submit" name="btnmessage"  value="Send">
        <?php mysqli_close($con);?>
	
	<br/>
	<br/>
</form>
</div>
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
	
</body>
</html>