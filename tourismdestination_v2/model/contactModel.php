<?php
	//import database
	require_once 'db_connection.php';
	
	//class
	class contactModel extends Connector{
		function __construct(){
			parent::__construct();
		}
		
		#--------------------------------------------------------------#
		#-- Carousel Featured destination							 --#
		#--------------------------------------------------------------#
		function sendSms($post){
			//getl the carousel featured destination
			$sql = "INSERT INTO inquiry_tb VALUES (?, ?, ?, ?, ?,'0',?)";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->bindValue(1, '');
			$query->bindParam(2, $post['name']);
			$query->bindParam(3, $post['mssg']);
			$query->bindParam(4, $post['email']);
			$query->bindParam(5, $post['contact']);
			$query->bindValue(6, '');
			$query->execute(); //run the query
			
			return $this->conn->lastInsertId(); //return
			
		}
		
		#--------------------------------------------------------------#
		#-- Hero Featured destination								 --#
		#--------------------------------------------------------------#
		function homeHero(){
			/*//get hero featured destination sql
			$sql = "SELECT * FROM hero_ft_tb";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->execute(); //run the query
			
			return $query->fetchall(PDO::FETCH_ASSOC); //get all the data and return*/
		}
		
	}
	
	
	
?>