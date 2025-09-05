<?php
require_once '../model/Messages.php';
session_start();
$function = isset($_GET['function'])? $_GET['function']: 'index';

$dashboard = new Dashboard();

if(isset($_SESSION['user_id'])){
	$dashboard->{$function}();
}else{
	header("Location: ../index.php");
}



class Dashboard{
	function index(){
		$message = new Messages();
		$chat = $message->getMessages();
		
		include '../view/dashboard_view.php';
	}
	function sendMessage(){
		//send message
		$text = $_POST['message'];
		$user_id = $_SESSION['user_id'];
		
		$message = new Messages();
		
		$chat = $message->addMessage($user_id, $text);
		
		echo json_encode($chat);
		
	}
}

