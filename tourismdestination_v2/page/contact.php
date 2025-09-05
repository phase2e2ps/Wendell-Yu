<?php
	//model 
	include '../model/contactModel.php';
	
	//global variable
	$page['page'] = 'Contact';
	$page['subpage'] = isset($_GET['subpage'])? $_GET['subpage']:'contact' ;
	
	session_start();
	
	if (!isset($_SESSION['loggedIn_id'])){
		//check for an action
		if (isset($_GET['function'])){
			//instanciate
			new ActiveContact($page);
		}else{
			//instanciate
			new Contact($page);
		}
	}else{
		header('location: ../page/admin.php');
	}
	
	#--------------------------------------------------------------#
	#--- CLASSES
	#--------------------------------------------------------------#
	//the default class
	class Contact{
		//encapsulation
		private $page = '';
		private $subpage = '';
		protected $contactModel = '';
		
		//constructor
		function __construct ($page){
			$this->page = $page['page']; //assigned the property value
			$this->subpage = $page['subpage']; //assigned the property value
			
			$this->contactModel = new contactModel(); //instance/object
			
			//run the method/behaviour
			$this->{$page['subpage']}();
		}
		
		function contact(){
			//get all the carousel in the database
			
			include '../views/contact.php'; //get the views
		}
	}
	
	
	//if there is an action
	class ActiveContact{
		//encapsulation
		private $page = '';
		private $subpage = '';
		protected $contactModel = '';
		
		//constructor
		function __construct ($page){
			$this->page = $page['page']; //assigned the property value
			$this->subpage = $page['subpage']; //assigned the property value
			
			$this->contactModel = new contactModel(); //instance/object
			
			//run the method/behaviour
			$this->{$_GET['function']}();
		}
		
		#	---------------------------	#
		/*function sendSms(){
			$sendSms = $this->contactModel->sendSms($_POST);
			
			header('location: ../page/contact.php?msg=Your message was sent!&isSuccess=1');
		}*/
		
	}
?>