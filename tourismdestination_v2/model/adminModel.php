<?php
	//import database
	require_once 'db_connection.php';
	
	//class
	class adminModel extends Connector{
		function __construct(){
			parent::__construct();
		}
		
		function getNotSeenMsg(){
			//getl the carousel featured destination
			$sql = "SELECT * FROM inquiry_tb WHERE inq_isSeen = '0' ORDER BY inq_id DESC";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->execute(); //run the query
			
			return $query->fetchall(PDO::FETCH_ASSOC); //get all the data and return
			
		}
		
		function getSeenMsg(){
			//getl the carousel featured destination
			$sql = "SELECT * FROM inquiry_tb WHERE inq_isSeen = '1' ORDER BY inq_id DESC";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->execute(); //run the query
			
			return $query->fetchall(PDO::FETCH_ASSOC); //get all the data and return
			
		}
		
		function viewmsg($msg_id){
			//get hero featured destination sql
			$sql = "SELECT * FROM inquiry_tb WHERE inq_id = ?";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->bindParam(1, $msg_id);
			$query->execute(); //run the query
			
			return $query->fetch(PDO::FETCH_ASSOC); //get all the data and return
		}
		
		function deletemsg($id){
			//get hero featured destination sql
			$sql = "DELETE FROM inquiry_tb WHERE inq_id = ?";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->bindParam(1, $id);
			$query->execute(); //run the query
			
			return $this->conn->lastInsertId(); //return
		}
		
		function get_cft_query(){
			//get hero featured destination sql
			$sql = "SELECT * FROM carousel_ft_tb";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->execute(); //run the query
			
			return $query->fetchAll(PDO::FETCH_ASSOC); //get all the data and return
		}
		
		function get_hft_query(){
			//get hero featured destination sql
			$sql = "SELECT * FROM hero_ft_tb";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->execute(); //run the query
			
			return $query->fetchAll(PDO::FETCH_ASSOC); //get all the data and return
		}
		
		function heroftBtn($post, $imgsql){
			//get hero featured destination sql
			$sql = "UPDATE `hero_ft_tb` 
				   SET `hft_title`=?,
					   `hft_subTitle`=?,
					   `hft_desc`=?,
					   `hft_date`=?
					   ".$imgsql."
				 WHERE `hft_id`=?";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->bindParam(1, $post['title']);
			$query->bindParam(2, $post['subtitle']);
			$query->bindParam(3, $post['desc']);
			$query->bindParam(4, $date);
			$query->bindParam(5, $post['id']);
			$query->execute(); //run the query
			
			return $this->conn->lastInsertId(); //return
		}
		
		function updateDestination($name, $desc, $set_img, $set_more, $id){
			//get hero featured destination sql
			$sql = "UPDATE carousel_ft_tb
				SET cft_name = ?,
					cft_desc = ?"
					. $set_img
					. $set_more
				. " WHERE cft_id = ?
			";
			
			$query = $this->conn->prepare($sql); //prepare the query
			$query->bindParam(1, $name);
			$query->bindParam(2, $desc);
			$query->bindParam(3, $id);
			$query->execute(); //run the query
			
			return $this->conn->lastInsertId(); //return
		}
	}
	
?>