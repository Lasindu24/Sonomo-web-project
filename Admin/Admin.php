<?php include('../Function.php') ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin</title>
	
	<style>
		
		body{
			background-repeat: no-repeat;
			background-attachment: fixed;  
			background-size: cover;
		}
		
		footer{ 
			background-image: url("../Images/013.jpg");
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
		
		.adduser{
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
		
		input[name=add], input[name=clr], input[name=updt], input[name=dlt]
		{
			border: none;
			outline: none;
			height: 40px;
			background: #FFFFFF;
			color: #000000;
			font-size: 18px;
			border-radius: 20px;
		}
		
		input[name=submit]:hover{
			cursor: pointer;
			background: #ffc107;
			color: #000000;
		}
		
		#user_type
		{
			border: none;
			outline: none;
			height: 40px;
			background: #FFFFFF;
			color: #000000;
			font-size: 18px;
			border-radius: 5px;
		}
		
		.input h1{
			margin: 0;
			padding: 0 0 20px;
			text-align: center;
			font-size: 22px;
			font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", "serif";
		}
		
	</style>
	
</head>

<body background="../images/010.jpg">
	
	<?php include('NavAdmin.php'); ?>
	
	
<?php

    // -------- CLEAR ------------
    if(isset($_GET['clr'])){
        `clear()`;    
    }
	
	//----------Delete------------
	
	if(isset($_POST['dlt'])){
		$user_id = $_POST['user_id'];
			$sql = "DELETE FROM users WHERE user_id=".$user_id."";
			
			if(mysqli_query($db,$sql)){
				$msg = "<div style=color:red;><b>Record Deleted!<b></div>";
			}
			else{
				$msg = "<div style=color:red;><b>Error :".mysqli_error($db)."<b></div>";
			}
	}

	
	//-----------update-----------
	
	if(isset($_POST['updt'])){
        $user_id = e($_POST['user_id']);
		$surname = e($_POST['surname']);
		$first_name = e($_POST['first_name']);
		$address = e($_POST['address']);
		$city = e($_POST['city']);
		$zip_code = e($_POST['zip_code']);
		$country = e($_POST['country']);
		$birth_date = e($_POST['birth_date']);
		$contact_no = e($_POST['contact_no']);
		$email = e($_POST['email']);
		$password = e($_POST['password']);
		
            $sql = "UPDATE users SET surname='".$surname."',first_name='".$first_name."',address='".$address."', city=".$city."',zip_code='".$zip_code."',country='".$country."',birth_date='".$birth_date."',contact_no='".$contact_no."',email='".$email."',password='".$password."' WHERE user_id=".$user_id."";
            
            if(mysqli_query($db,$sql)){
				$msg = "<div style=color:blue;><b>Record Updated!<b></div>";
			}
			else{
				$msg = "<div style=color:red;><b>Error :".mysqli_error($db)."<b></div>";
			}
    }

?>
	
	<form method="post" action="Admin.php" class="adduser">
		
		<h1 align="center">Add User</h1>
		
		<div class="input-group">
			
			<input type="text" placeholder="UserId" name="user_id" value="<?php echo $user_id; ?>">
		</div>

		<div class="input-group">
			
			<input type="text" placeholder="SurName" name="surname" value="<?php echo $surname; ?>">
		</div>
		<div class="input-group">
			
			<input type="text" placeholder="First Name" name="first_name" value="<?php echo $first_name; ?>">
		</div>
		<div class="input-group">
			
			<input type="text" placeholder="Address" name="address" value="<?php echo $address; ?>">
		</div>
		<div class="input-group">
			
			<input type="text" placeholder="City" name="city" value="<?php echo $city; ?>">
		</div>
		<div class="input-group">
			
			<input type="text" placeholder="ZIP Code" name="zip_code" value="<?php echo $zip_code; ?>">
		</div>
		<div class="input-group">
			
			<input type="text" placeholder="Country" name="country" value="<?php echo $country; ?>">
		</div>
		<div class="input-group">
			
			<input type="date" placeholder="Birth Day" name="birth_date" value="<?php echo $birth_date; ?>">
		</div>
		<div class="input-group">
			
			<input type="text" placeholder="Contact Number" name="contact_no" value="<?php echo $contact_no; ?>">
		</div>
		<div class="input-group">
			
			<input type="email" placeholder="Email" name="email" value="<?php echo $email; ?>">
		</div>
		<div class="input-group">
			
			<input type="password" placeholder="Password" name="password" value="<?php echo $password; ?>">
		</div>
		<div class="input-group">
			
			<select name="user_type" id="user_type" >
				<option value="admin">Admin</option>
				<option value="user">User</option>
			</select>
		</div>
		<br/>
		<div class="input-group">
			<input name="add" value="Add User" type="submit" class="btn btn-info form-control" >
			&nbsp;
			<input name="clr" value="Clear" type="submit" class="btn btn-info form-control" >
			&nbsp;
			<input name="updt" value="Update" type="submit" class="btn btn-info form-control" >
			&nbsp;
			<input name="dlt" value="Delete" type="submit" class="btn btn-info form-control" >
		</div>
		
		<br/>
		
		<?php echo display_error(); ?>
	</form>
	
	<br/>
	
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