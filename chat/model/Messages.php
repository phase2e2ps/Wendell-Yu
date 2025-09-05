<?php
require_once 'db_connection.php';


class Messages extends Connector{
	public function __construct(){
		parent::__construct();
	}
	
	function addMessage($user_id, $message){
		$sql = "INSERT INTO messages(user_id, message) VALUES(?,?)";
		$query = $this->conn->prepare($sql);
		$query->bindParam(1, $user_id);
		$query->bindParam(2, $message);
		$query->execute();
		
		return $this->getMessages();
	}
	
	function getMessages(){
		$sql = "SELECT u.username, m.user_id, m.message, m.date_sent FROM messages as m INNER JOIN users as u ON m.user_id = u.id ORDER BY date_sent ASC";
		$query = $this->conn->query($sql);
		
		return $query->fetchall(PDO::FETCH_ASSOC); //get all the data and return
	}
}