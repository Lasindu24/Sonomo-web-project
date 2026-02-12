<?php 
	session_start();

	// connect to database
	$db = mysqli_connect('localhost','root', '', 'sono_project',`3306`);
	
	
	// variable declaration
    $user_id = "";
	$surname = "";
	$first_name = "";
	$address = "";
	$city = "";
	$zip_code = "";
	$country = "";
	$birth_date = "";
	$contact_no = "";
	$email = "";
	$password = "";

	$errors = array(); 
	$_SESSION['success'] = "";

	// call the register() function if register_btn is clicked
	if (isset($_POST['submit'])) {
		register();
	}

	// call the login() function if register_btn is clicked
	if (isset($_POST['login'])) {
		login();
	}

	if (isset($_GET['logout'])) {
		session_destroy();
		unset($_SESSION['users']);
		header("location: ../Login.php");
	}

	// REGISTER USER
	function register(){
		global $db, $errors;

		// receive all input values from the form
		// $user_id = e($_POST['user_id']);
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


		// form validation: ensure that the form is correctly filled
		if (empty($surname)) { 
			array_push($errors, "sur Name is required"); 
		}
		if (empty($first_name)) { 
			array_push($errors, "First Name is required"); 
		}
		if (empty($address)) { 
			array_push($errors, "Address is required"); 
		}
		if (empty($city)) { 
			array_push($errors, "City is required"); 
		}
		if (empty($zip_code)) { 
			array_push($errors, "ZIP Code is required"); 
		}
		if (empty($country)) { 
			array_push($errors, "Country is required"); 
		}
		if (empty($birth_date)) { 
			array_push($errors, "Birth Day is required"); 
		}
		if (empty($contact_no)) { 
			array_push($errors, "Contact Number is required"); 
		}
		if (empty($email)) { 
			array_push($errors, "Email is required"); 
		}
		if (empty($password)) { 
			array_push($errors, "Password is required"); 
		}
		

		// register user if there are no errors in the form
		if (count($errors) == 0) {
			$password = md5($password);  
			
			//encrypt the password before saving in the database

			if (isset($_POST['user_type'])) {
				$user_type = e($_POST['user_type']);
				$query = "INSERT INTO users (surname,first_name,address,city,zip_code,country,birth_date,contact_no,email,password,user_type) 
						  VALUES('$surname','$first_name','$address','$city','$zip_code','$country','$birth_date','$contact_no','$email','$password','$user_type')";
				
				mysqli_query($db, $query);
				$_SESSION['success']  = "User Account Created...!";
				header('location: Admin.');
			}else{
				$query = "INSERT INTO users (surname,first_name,address,city,zip_code,country,birth_date,contact_no,email,password,user_type) 
				
						  VALUES('$surname','$first_name','$address','$city','$zip_code','$country','$birth_date','$contact_no','$email','$password','user')";
				
				mysqli_query($db, $query);

				// get id of the created user
				$logged_in_user_id = mysqli_insert_id($db);

				$_SESSION['user'] = getUserById($logged_in_user_id); 
				
				// put logged in user in session
				$_SESSION['success']  = "You are now logged in";
				header('location: LogIn.php');				
			}

		}

	}

	// return user array from their id
	function getUserById($id){
		global $db;
		$query = "SELECT * FROM users WHERE id=" . $id;
		$result = mysqli_query($db, $query);

		$user = mysqli_fetch_assoc($result);
		return $user;
	}

	// LOGIN USER
	function login(){
		global $db, $email, $errors;

		// grap form values
		$email = e($_POST['email']);
		$password = e($_POST['password']);

		// make sure form is filled properly
		if (empty($email)) {
			array_push($errors, "Email is required");
		}
		if (empty($password)) {
			array_push($errors, "Password is required");
		}

		if (count($errors) == 0) {
			// $password = md5($password);

			$query = "SELECT * FROM `users` WHERE `email` = '".$email."' AND `password` = '".$password."'";
			$results = mysqli_query($db, $query);

			if (mysqli_num_rows($results) == 1) {
				
				$logged_in_user = mysqli_fetch_assoc($results);
				if ($logged_in_user['user_type'] == 'admin') {

					$_SESSION['user'] = $logged_in_user;
					$_SESSION['success']  = "You are now logged in";
					header('location: Admin/Admin.php');		  
				}else{
					$_SESSION['user'] = $logged_in_user;
					$_SESSION['success']  = "You are now logged in";

					header('location: Home.php');
				}
			}else {
				array_push($errors, "Incorrect username or password...!");
			}
		}
	}

	function isLoggedIn()
	{
		if (isset($_SESSION['user'])) {
			return true;
		}else{
			return false;
		}
	}

	function isAdmin()
	{
		if (isset($_SESSION['user']) && $_SESSION['user']['user_type'] == 'admin' ) {
			return true;
		}else{
			return false;
		}
	}

	// escape string
	function e($val){
		global $db;
		return mysqli_real_escape_string($db, trim($val));
	}

	function display_error() {
		global $errors;

		if (count($errors) > 0){
			echo '<div class="error">';
				foreach ($errors as $error){
					echo $error .'<br>';
				}
			echo '</div>';
		}
	}

?>