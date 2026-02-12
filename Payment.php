<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Payment</title>
	
	<style>
		
		.bg
		{
		background-image: url("Images/045.jpeg");
		background-repeat: no-repeat;
		background-size: cover;
		background-attachment: fixed;
		}
		
		.container1{
			max-width: 900px;
			border-radius: 20px;
			margin: auto;
			background:rgba(0,0,0,0.8);
			box-sizing: border-box;
			padding: 40px;
			margin-bottom: 40px;
			font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", "serif";
		}
		
		label{
			color: #FFFFFF;
			font-size: 20px;
			font-family: "Times New Roman";
		}
		
		input{
			
			border-radius: 20px;
			text-align: center;
			color: #000000;
		}
		
		h2{
			color: #FFFFFF;
			font-size: 20;
			font-family: "Times New Roman";
			
		}
		
		button{
			border: none;
			outline: none;
			height: 40px;
			background: #FFFFFF;
			color: #000000;
			font-size: 18px;
			border-radius: 20px;
		}
		
		button :hover{
			cursor: pointer;
			background: #ffc107;
			color: #000000;
		}
		
		footer{ 
			background-image: url("Images/013.jpg");
			padding: 60px 0 30px 0;
			background-size: cover;
			color: #FFFFFF;
			margin-top: 2%;
			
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
	
	<h1 align="center"><font color="#FFFFFF" face="Trajan Pro" size="20"><b>Payment</b></font></h1>
	
	<p align="center"><font color="#FFFFFF" face="Trajan Pro" size="3">Complete Your Payment Here..</p></font>
	
	<br/>
	
	<div align="center" class="container1">
		
    <form class="f1">
    <table class="table table-borderless">
		<thead>
		<tr>
		<th><h2>Billing Address</h2></th>
		<th><h2>Payment</h2></th>
		</tr>
		</thead>
		
    <tbody>
		
		<tr>
<!---------------------full name-->
			
			<div class="form-row">
				<td>
				<div class="form-group col-lg-8">
				<label for="Full Name"><p><i class="fa fa-user" aria-hidden="true"></i>Full Name</p></label>
				<input type="text" class="form-control-file" name="fullname" placeholder="Lasindu madushan" required>
				</div>
				</td>
				
<!--------------------------cards-->
				
				<td>
				<div class="form-group col-lg-6">
				<label>Accepted cards</label><br>
				<img src="Images/cards.png" alt="" height="50" width="200">
				</div>
				</td>
				</tr>
			
			</div>
		
    </div>
		
 <!--------------------------email-->
		
    <div class="form-row">
		
		<tr>
			<td>
			<div class="form-group col-lg-8">
			<label for="email"><p>Email</p></label>
			<input type="email" class="form-control-file" name="email" placeholder="madushanlasindu5@gmail.com" required>
			</div>
			</td>
			
<!---------------------name on card-->
			
			<td>
			<div class="form-group col-lg-8">
			<label for="name on card"><p>Name on card</p></label>
			<input type="text" class="form-control-file" name="name-on_card" placeholder="Lasindu madushan" required>
			</div>
			</td>
		</tr>
		
    </div>
    
 <!--------------------------address-->
		
    <div class="form-row">
		
		<tr>
			<td>
			<div class="form-group col-lg-8">
			<label for="address"><p>Address</p></label>
			<input type="text" class="form-control-file" name="address" placeholder="78/122/A,Dehiwala" required>
			</div>
			</td>
			
<!------------------------card number-->
			
			<td>
			<div class="form-group col-lg-8">
			<label for="card number"><p>Credit card number</p></label>
			<input type="text" class="form-control-file" name="credit_card_number" placeholder="xxxx-xxxx-xxxx" required>
			</div>
			</td>
		</tr>
		
    </div>
   
<!--------------------------------city-->
		
    <div class="form-row">
		
		<tr>
			<td>
			<div class="form-group col-lg-8">
			<label for="city"><p>City</p></label>
			<input type="text" class="form-control-file" name="city" placeholder="Dehiwala" required>
			</div>
			</td>

<!----------------------Month of expiry-->
			
			<td>
				<div class="form-group col-lg-8">
				<label for="month of expiry"><p>Month of expiry</p></label>
				<select id="inputmonthofexpiry" class="form-control">
				<option selected>January</option>
				<option>February</option>
				<option>March</option>
				<option>April</option>
				<option>MAy</option>
				<option>June</option>
				<option>July</option>
				<option>August</option>
				<option>September</option>
				<option>October</option>
				<option>November</option>
				<option>December</option>
				</select>
				</div>
			</td>
		</tr>
		
    </div>
    
    <div class="form-row">
		
		<tr>

<!-------------------------------state-->
			
			<td>
			<div class="form-group col-lg-8">
			<label for="state"><p>State</p></label>
			<input type="text" class="form-control-file" name="state" placeholder="Colombo" required>
			</div>
			</td>
			
<!----------------------------------zip-->
			
			<td>
			<div class="form-group col-lg-8">
			<label for="zip"><p>Zip</p></label>
			<input type="text" class="form-control-file" name="zip" placeholder="xxxx" required>
			</div>
			</td>

		</tr>
		
    </div>
		
<!------------------------year of expiry-->
		
    <div class="form-row">
		
		<tr>
			<td>
			<div class="form-group col-lg-8">
			<label for="year of expiry"><p>Year of expiry</p></label>
			<select id="inputyearofexpiry" class="form-control">
			<option selected>2020</option>
			<option>2023</option>
			<option>2024</option>
			<option>2025</option>
			<option>2026</option>
			<option>2027</option>
			<option>2028</option>
			<option>2029</option>
			<option>2030</option>
			<option>2031</option>
			<option>2032</option>
			<option>2033</option>
			</select>
			</div>
			</td>
			
<!------------------------------------cvv-->
	   
		   <td>
		   <div class="form-group col-lg-8">
		   <label for="cvv"><p>CVV</p></label>
		   <input type="text" class="form-control-file" name="cvv" placeholder="xxx" required>
		   </div>
		   </td> 
			
		</tr>
		
    </div>
		
   </tbody>
		
 </table>
	
    <div align="left" class="custom-control custom-checkbox">
   <input type="checkbox" class="custom-control-input" id="customCheck1">
   <label class="custom-control-label" for="customCheck1">Shipping address and the biling address are same</label>
    </div>
	
     <div align="center" class="form-group">
		 
		 <br/>
		 
<!---------------------------Button trigger-->
		 
<button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#exampleModal">
 Complete payment
</button>

<!-------------------------------------Modal-->
		 
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Book Shop</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Payment completed Successfully!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>
    </div>
    
    </form>
    </div>
<br/>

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