<?php
	//model 
	//include '../model/contactModel.php';
	
	//global variable
	$page['page'] = 'Explore';
	$page['subpage'] = isset($_GET['subpage'])? $_GET['subpage']:'explore' ;
	
	session_start();
	
	if (!isset($_SESSION['loggedIn_id'])){
		//check for an action
		if (isset($_GET['function'])){
			//instanciate
			new ActiveExplore($page);
		}else{
			//instanciate
			new Explore($page);
		}
	}else{
		header('location: ../page/admin.php');
	}
	
	#--------------------------------------------------------------#
	#--- CLASSES
	#--------------------------------------------------------------#
	//the default class
	class Explore{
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
		
		function explore(){
			//get all the carousel in the database
			
			include '../views/explore.php'; //get the views
		}
	}
	
	
	//if there is an action
	class ActiveExplore{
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