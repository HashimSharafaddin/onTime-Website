<?php 
	session_start();
	include("../include/connection.php");
	include("../include/security.php");
	include("../include/db_helper.php");
	
	$email = isset($_POST['email']) ? sanitizeString($_POST['email']) : '';
	$password = isset($_POST['password']) ? sanitizeString($_POST['password']) : '';
	
	if(empty($email))
	{
		 $_SESSION['msg']="1"; 
		 header( "Location:../index.php");
		 exit;
	}
	else if(empty($password))
	{
		$_SESSION['msg']="2"; 
		header( "Location:../index.php");
		exit;		 
	}
	
	// Validate email format
	if(!validateEmail($email))
	{
		$_SESSION['msg']="3"; 
		header( "Location:../index.php");
		exit;
	}
	 
	// Use prepared statement
	$qry = "SELECT * FROM tbl_admin WHERE email = ? AND password = ?";
	$row = dbFetchOne($conn, $qry, array($email, $password));
	
	if($row)
	{ 
		$_SESSION['id'] = $row['id'];
		$_SESSION['admin_name'] = $row['email'];
		header( "Location:../home.php");
		exit;
	}
	else
	{
		$_SESSION['msg']="4"; 
		header( "Location:../index.php");
		exit;		 
	}
?> 