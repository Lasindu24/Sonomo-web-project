<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Nav</title>
	
<link rel="stylesheet" href="style.css"/>
	
</head>
	
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

	<script type="text/javascript" src="Scripts/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="Scripts/bootstrap.min.js"></script>

<body>
	
	<div class="container">
		<nav class="navbar navbar-expand-md navbar-dark bg dark sticky-top">
			
			<button class="navbar-toggler" data-toggle="collapse" data-target="collapse_target"><span class="navbar-toggler-icon"></span></button>
			
			<div class="collapse navbar-collapse" id="collapse_target">
			
			<span class="navbar-text"><font color="#FFFFFF">Book Shop</font></span> &nbsp; &nbsp;
			
		<ul class="nav nav-tabs">
			
		<li class="nav-item">
		  </li>
			
		<li class="nav-item">
			<a class="nav-link" href="AddProduct.php"> Add Products</a>
		  </li>
			
		<li class="nav-item">
			<a class="nav-link" href="AdminFeed.php"> Feedback</a>
		  </li>
			
		<li class="nav-item">
			<a class="nav-link" href="Admin.php"> Add Users</a>
		  </li>
			
		<div>
				<?php  if (isset($_SESSION['user'])) : ?>
					<strong style="color: #FFFFFF"><?php echo $_SESSION['user']['first_name']; ?></strong>

					<small>
						<i  style="color: #888;">(<?php echo ucfirst($_SESSION['user']['user_type']); ?>)</i> 
						&nbsp;
						<a class="lgout" href="../Home.php">Logout</a>
					</small>

				<?php endif ?>
			</div>
			
		</ul>
			</div>
			
	</nav>
	</div>
	
	
</body>
</html>