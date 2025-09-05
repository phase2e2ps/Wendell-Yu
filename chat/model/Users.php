<?php
require_once 'db_connection.php';


class Users extends Connector{
	public function __construct(){
		parent::__construct();
	}
	
	function getUserWhere($username, $password){
		$sql = "SELECT * FROM users WHERE username = ? AND password = ?";
		$query = $this->conn->prepare($sql); //prepare the query
		
		$query->bindParam(1, $username);
		$query->bindParam(2, $password);
		$query->execute(); //run the query
		
		return $query->fetchall(PDO::FETCH_ASSOC); //get all the data and return
	}
}