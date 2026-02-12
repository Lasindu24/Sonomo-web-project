<?php
	//create connection
	
	$host =`localhost`;
	$dbusername = `root`;
	$dbpassword = `Lasi123`;
	$dbname = `sono_project`;
	
	$conn = mysqli_connect($host, $dbusername, $dbpassword, $dbname);
	
	//checking the connection
	if(mysqli_connect_errno()){
		die
			('Database connection failed'.mysqli_connect_error());
	}
	else{
		echo "Successfully Connected!";
	}
	?>