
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
<title>Add Products</title>
	
	<style>
	
	.bg{
			background-image: url("../Images/006.jpg");
			background-repeat: no-repeat;
			background-size: cover;
			background-attachment: fixed;
		}
		
		label{
			color: #FFFFFF;
			text-decoration: none;
			font-size: 20px;
		}
		
		input[type=file], [type=submit]{
			border: none;
			outline: none;
			height: 40px;
			background: #FFFFFF;
			color: #000000;
			font-size: 18px;
			border-radius: 20px;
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
		
		input[type=submit]:hover{
			cursor: pointer;
			background: #ffc107;
			color: #000000;
		}
		
		input[type=submit]{
			background: #000000;
			color: #FFFFFF;
			border: none;
			border-radius: 20px;
		}
		
		
	</style>
	
</head>
	
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
	<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>

<body class="bg">
	
	<?php include('NavAdmin.php'); ?>
	
	<br/>	
	
<?php
$server = "localhost";
$user = "root";
$pass ="Lasi123";
$databse = "sono_project";

$db = mysqli_connect($server,$user,$pass,$databse);
	
//-------------- Connection--------
$productid="";
$pprice="";
$description="";
$pimage ="";
$arrType=array("jpg","jpeg","png");
?>
	
	<?php
		
		// -------- CLEAR ------------
    if(isset($_GET['clr'])){
       `clear()`;    
    }
	
		//-------------------ADD------------------------
		
		if(isset($_POST['add'])){
			// Check if 'imageUpload' key exists in $_FILES array
			if(isset($_FILES['imageUpload'])){
				$image = $_FILES['imageUpload']['name'];
			}
   
   if(!empty($image)){
	 $productid= $_POST['productid'];
	 $pprice=$_POST['pprice'];
	 $description=$_POST['description'];
	 
	 $temp = $_FILES['imageUpload']['tmp_name'];
 	 $path = "img/";

	 $ext = explode(".",$pimage);
	 if(in_array($ext[1],$arrType)){
		 
			$sql="INSERT INTO addproduct VALUES (".$productid.",'".$pprice."','".$description."',' ".$path.$pimage."')";
			if(mysqli_query($db,$sql)){
				$msg="<div style=color:blue;><b>New Product Inserted!</b></div>";
				
			}else{
				$msg="<div style=color:red;><b>Error :".mysqli_error($db)."</b></div>";
			}
	 }
	 else{
		 $msg="<div style=color:red;><b>Invalid File Type</b></div>"; 
	 }
   }
   else{
	  $msg="<div style=color:red;><b>Please Select an Image</b></div>"; 
   }
 }
	
	//-------------------Delete------------------------
	
		if(isset($_POST['dlt'])){
		$productid  = $_POST['productid'];
			$sql = "DELETE FROM addproduct WHERE productid =".$productid ."";
			
			if(mysqli_query($db,$sql)){
				$msg = "<div style=color:red;><b>Record Deleted!<b></div>";
			}
			else{
				$msg = "<div style=color:red;><b>Error :".mysqli_error($db)."<b></div>";
			}
	}
	
	
	//-------------------Update------------------------
	
	
	if(isset($_POST['updt'])){
		$productid  = $_POST['productid'];
		$pprice  = $_POST['pprice'];
		$description =$_POST['description'];
		$pimage =$_POST['pimage'];
		
			$sql = "UPDATE products SET pprice='".$pprice."',description ='".$description."',pimage ='".$pimage."' WHERE productid =".$productid ."";
			
			if(mysqli_query($db,$sql)){
				$msg = "<div style=color:blue;><b>Record Updated!<b></div>";
			}
			else{
				$msg = "<div style=color:red;><b>Error :".mysqli_error($db)."<b></div>";
			}
	}
	
	?>
	
	<h1 align="center"><font color="black" face="Trajan Pro" size="+15"><b>Add Products</b></font></h1>
	
	<form method="post" action="AddProduct.php" class="addproduct">
	
	<div class="container" align="center" style="opacity: 0.9; padding-top: 40px; padding-left: 150px;">	
<table width="530" border="0" height="450">
  <tr>
    <td><label>Product ID</label></td>
    <td><input name="productid" type="text" value="<?php echo $productid ?>" class="form-control"/></td>
  </tr>
  <tr>
    <td><label>Product Price</label></td>
    <td><input name="pprice" type="text" value="<?php echo $pprice ?>" class="form-control"/></td>
  </tr>
	<tr>
    <td><label>Product Description</label></td>
    <td><input name="description"  type="text" value="<?php echo $description ?>"class="form-control"/></td>
  </tr>
  <tr>
    <td><label>Product Image</label></td>
    <td><input name="imageUpload"enctype="multipart/form-data" type="file"/><br />
        <?php echo $pimage;?></td>
  </tr>


</table>
 <br />
		
	<div class="input-group">
			<input name="add" value="Add products" onclick="uploadImg();" type="submit" class="btn btn-info form-control" >
			&nbsp;
			<input name="clr" value="Clear" type="submit" class="btn btn-info form-control" >
			&nbsp;
			<input name="updt" value="Update" type="submit" class="btn btn-info form-control" >
			&nbsp;
			<input name="dlt" value="Delete" type="submit" class="btn btn-info form-control" >
		</div>

<br /> <br />

</form>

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
	<script src="script.js"></script>
</body>
</html>