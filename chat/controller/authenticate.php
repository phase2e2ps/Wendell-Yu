<?php
require_once '../model/Users.php';
session_start();
$function = $_GET['function'];

$authenticate = new Authenticate();

$authenticate->{$function}();



class Authenticate{
	function login(){
		$username = $_POST['username'];
		$password = $_POST['password'];
		
		$users = new Users();
		$users_list = $users->getUserWhere($username, $password);
		if(count($users_list) > 0 ){
			//dashboard
			$_SESSION['user_id'] = $users_list[0]['id'];
			header("Location: dashboard.php");
		}else{
			header("Location: ../index.php");
		}
		print_r($users_list);
	}
	function register(){
		echo 'register';
	}
}