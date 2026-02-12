<?php

include('../Function.php');

if (!isAdmin()){
	$_SESSION['msg'] = "You Must LogIn First";
	header('location: ../Login.php');
}

?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>View feedback</title>
	
	<style>
		
		.bg{
			background-image: url("../Admin/old-retro-antique-vintage.jpg");
			background-repeat: no-repeat;
			background-size: cover;
			background-attachment: fixed;
		}
		
		.btn1{
			border: none;
			outline: none;
			height: 40px;
			width: 130px;
			background: #FFFFFF;
			color: #000000;
			font-size: 18px;
			border-radius: 9px;
		}
		
		footer{ 
			background-image: url("../Images/013.jpg");
			padding: 60px 0 30px 0;
			background-size: cover;
			color: #FFFFFF;
			margin-top: 24%;
			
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
	
<body class="bg">
	
	<?php include('NavAdmin.php');?>
	
	<?php
$server = "localhost";
$user = "root";
$pass = "Lasi123";
$database = "sono_project";

$con = mysqli_connect($server,$user,$pass,$database);

// variable declaration-------------------------
$fb_name = "";
$fb_email = "";
$fb_message = "";	
$sql = "";	
	
?>
	
<div align="center" style="padding-top:20px; padding-right:20px;">

<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="get">
	
<div class="btn1">
<input type="submit" name="btnview" value="View Feedback" class="btn1" />
</div>
	
</form>
</div>

            
<!---------Get details in database------------------>       
<?php 
if (isset($_GET['btnview'])){
	
	$sql ="SELECT *FROM feedback";
	
	$result =mysqli_query($con,$sql);
	if(mysqli_num_rows($result)>0){
		echo "<table style=padding-left:60px;>";
		echo "<tr style=background-color:#333;color:white;>
		<th>"."customer name"."</th>
		<th>"."customer email"."</th>
		<th>"."customer feedback"."</th>
		</tr>
		<br>";
		$r=1;
		$crl="";
		while($row =mysqli_fetch_row($result)){
			if($r%2==0){
				$crl="#FFF";
			}
			else{
				$crl="#FFFF";
			}
			echo"<tr style=background-color:#333;color:white;>
			<td> ".$row[0]."</td>
			<td> ".$row[1]."</td>
			<td> ".$row[2]."</td>
			</tr><br>";
			$r++;
			
		}
		echo "</table>";
		
	}
	else{
		echo"<h3 style=color:red;>Not Found !!</h3>";
}
}
		
?>
<?php mysqli_close($con);?>

</div>
	
	<footer id="footer">
		<div class="footer-top">
			<div class="container">
				<div class="row">
					<div class="col-lg-4 col-md-6 footer-info">
                    <h3><font color="#FFFFFF" face="Trajan Pro" size="3"><b>SONOMO Bookshop</b></font></h3>
					<img src="../images/logo2.png" width="50%" height="50%">
						<p><font color="#FFFFFF" face="Trajan Pro" size="3"><b>There is no friend as loyal as a book....</b></font></p>
					</div>
					
					<div class="col-lg-2 col-md-6 footer-links">
						<ul>	
						<li><a href="AddProduct.php">Add Products</a></li>
						<li><a href="AdminFeed.php">Feedback</a></li>
					    <li><a href="Admin.php">Add users</a></li>
						</ul>
					</div>
					
					<div class="col-lg-3 col-md-6 footer-contact">
						
						<h3><font color="#FFFFFF" face="Trajan Pro" size="4"><b>Contact Us</b></font></h3>
                        <p><font face="Trajan Pro"><b>78/122/A,<br/>Dehiwala, <br/>Mount Lavinia<br/>10350<br/> Tel : +94724380859<br/>Email : madushanlasindu5@gmail.com</b></font></p>
						
					</div>
					
					<div class="col-lg-3 col-md-6 footer-social">
						
						<h3><font color="#FFFFFF" face="Trajan Pro" size="4"><b>Find Us On</b></font></h3>
						
						<a href="https://web.facebook.com/profile.php?id=100088895463924" ><img src="../images/facebook.png" width="40" height="40" /> </a>
						<a href="https://www.instagram.com/two_sixteen_/"><img src="../images/instagram.png" width="40" height="40" /></a>
						<a href=""><img src="../images/twitter_PNG28.png" width="40" height="40" /></a>
										
						
					</div>
					
				</div>
			</div>
		</div>
	</footer>
	
</body>
</html>