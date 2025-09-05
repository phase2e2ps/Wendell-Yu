<?php
	//model 
	//include '../model/contactModel.php';
	
	//global variable
	$page['page'] = 'Services';
	$page['subpage'] = isset($_GET['subpage'])? $_GET['subpage']:'services' ;
	
	session_start();
	
	if (!isset($_SESSION['loggedIn_id'])){
		//check for an action
		if (isset($_GET['function'])){
			//instanciate
			new ActiveServices($page);
		}else{
			//instanciate
			new Services($page);
		}
	}else{
		header('location: ../page/admin.php');
	}
	
	#--------------------------------------------------------------#
	#--- CLASSES
	#--------------------------------------------------------------#
	//the default class
	class Services{
		//encapsulation
		private $page = '';
		private $subpage = '';
		protected $contactModel = '';
		
		//constructor
		function __construct ($page){
			$this->page = $page['page']; //assigned the property value
			$this->subpage = $page['subpage']; //assigned the property value
			
			//$this->contactModel = new contactModel(); //instance/object
			
			//run the method/behaviour
			$this->{$page['subpage']}();
		}
		
		function services(){
			//get all the carousel in the database
			
			include '../views/services.php'; //get the views
		}
	}
	
	
	//if there is an action
	class ActiveServices{
		//encapsulation
		private $page = '';
		private $subpage = '';
		protected $contactModel = '';
		
		//constructor
		function __construct ($page){
			$this->page = $page['page']; //assigned the property value
			$this->subpage = $page['subpage']; //assigned the property value
			
			//$this->contactModel = new contactModel(); //instance/object
			
			//run the method/behaviour
			$this->{$_GET['function']}();
		}
		
		#	---------------------------	#
		function sendSms(){
			$sendSms = $this->contactModel->sendSms($_POST);
			
			header('location: ../page/contact.php?msg=Your message was sent!&isSuccess=1');
		}
		
	}
?>