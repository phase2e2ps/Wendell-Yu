<?php
	//model 
	include '../model/homeModel.php';
	include '../model/adminModel.php';
	
	//global variable
	$page['page'] = 'Admin';
	$page['subpage'] = isset($_GET['subpage'])? $_GET['subpage']:'dashboard' ;
	
	session_start();
	
	if (isset($_SESSION['loggedIn_id'])){ //proceed to the admin page
		//check for an action
		if (isset($_GET['function'])){
			//instanciate
			new ActiveAdmin($page);
		}else{
			//instanciate
			new Admin($page);
		}
	}else{ // go back to the login page or home page
		header('location: ../page/home.php');
	}
	
	#--------------------------------------------------------------#
	#--- CLASSES
	#--------------------------------------------------------------#
	//the default class
	class Admin{
		//encapsulation
		private $page = '';
		private $subpage = '';
		protected $adminModel = '';
		protected $homeModel = '';
		
		//constructor
		function __construct ($page){
			$this->page = $page['page']; //assigned the property value
			$this->subpage = $page['subpage']; //assigned the property value
			
			$this->adminModel = new adminModel(); //instance/object
			$this->homeModel = new homeModel(); //instance/object
			
			//run the method/behaviour
			$this->{$page['subpage']}();
		}
		
		function dashboard(){
			
			//$carousel = $this->homeModel->homeCarousel();
			//$hero = $this->homeModel->homeHero();
			
			//get all the message
			$notSeenMsg = $this->adminModel->getNotSeenMsg();
			$seenMsg = $this->adminModel->getSeenMsg();
			
			include '../views/dashboard.php'; //get the views
		}
		
		function inquiry(){
			
			//$carousel = $this->homeModel->homeCarousel();
			//$hero = $this->homeModel->homeHero();
			
			//get all the message
			$notSeenMsg = $this->adminModel->getNotSeenMsg();
			$seenMsg = $this->adminModel->getSeenMsg();
			
			include '../views/inquiry.php'; //get the views
		}
		
		function homePage(){
			
			$get_cft_query = $this->adminModel->get_cft_query();
			$get_hft_query = $this->adminModel->get_hft_query();
			//$hero = $this->homeModel->homeHero();
			
			//get all the message
			//$notSeenMsg = $this->adminModel->getNotSeenMsg();
			//$seenMsg = $this->adminModel->getSeenMsg();
			
			include '../views/homePage.php'; //get the views
		}
		
	}
	
	
	//if there is an action
	class ActiveAdmin{
		//encapsulation
		private $page = '';
		private $subpage = '';
		protected $adminModel = '';
		protected $homeModel = '';
		
		//constructor
		function __construct ($page){
			$this->page = $page['page']; //assigned the property value
			$this->subpage = $page['subpage']; //assigned the property value
			
			$this->adminModel = new adminModel(); //instance/object
			$this->homeModel = new homeModel(); //instance/object
			
			//run the method/behaviour
			$this->{$_GET['function']}();
		}
		
		function viewmsg(){
			//get all the message
			$notSeenMsg = $this->adminModel->getNotSeenMsg();
			$seenMsg = $this->adminModel->getSeenMsg();
			
			//get the specified message
			$getMsg = $this->adminModel->viewmsg($_GET['msg_id']);
			
			include '../views/inquiry.php';
		}
		
		function deletemsg(){
			//get all the message
			$deletemsg = $this->adminModel->deletemsg($_GET['delete_id']);
			
			include '../views/inquiry.php';
			echo '<script>alert("Message has been deleted!");</script>';
		}
		
		function heroftBtn(){
			//validate heroftBtn
			
			//get the data and stored it to the variable
			$title = $_POST['title'];
			$subtitle = $_POST['subtitle'];
			$desc = $_POST['desc'];
			$img = $_POST['img'];
			$id = $_POST['id'];
			
			//preparatory variable
			$imgsql = "";
			$imglink = 0;
			
			//validate image link
			if (!empty($img)){
				$imglink = 1; //preparatory
				$imgsql = ", hft_img = '$img'";
			}
			//end validation
				
			$heroftBtn = $this->adminModel->heroftBtn($_POST, $imgsql);
			
			header('location: ../page/admin.php?subpage=homePage');
			//echo '<script>alert("Message has been deleted!");</script>';
		}
		
		function updateDestination(){
			//validate heroftBtn
			//get values and set variables
			$id = $_POST['id'];
			$name = $_POST['name'];
			$desc = $_POST['desc'];
			$changeImageLink = $_POST['changeImaneLink'];
			$moreLink = $_POST['moreLink'];
			
			//identify variables needed for the process
			$imgLinkLoc = 0; //false, default for validation
			$imgLinkOnl = 0; //false, default for validation
			$imgLink = 0; //false, default for validation
			$moreLinkBtn = 0; //false, default for validation
			$set_img = ""; //for preparatory query 
			$set_more = ""; //for preparatory query 
			
			//if the type of input is "file" then use the $_FILES[] request
			//						name		   index
			$changeImage = $_FILES['changeImane']['name'];
			/*									   
				indexes are: 
					name - The original filename on the client machine.
					type - he MIME type of the file, if the browser provided this information (e.g., image/jpeg, application/pdf).
					tmp_name - The temporary filename of the file as it was stored on the server during the upload process.
					error - The error code associated with the file upload, indicating success or a specific issue (e.g., UPLOAD_ERR_OK for success).
					size - The size of the uploaded file in bytes.
					
			*/
			
			//##################################################//
			/* -----------------validate input----------------- */
			//##################################################//
			//validate if the admin wants to change/update the image
			if (!empty($changeImage)){
				$imgLinkLoc = 1; //set true for validation
				$set_img = ", cft_img = '".$changeImage."', cft_imgLink = '0'"; //for preparatory query 
			}
			
			//validate if the admin wants to change/update the image
			//if the admin wants to use a link
			if (!empty($changeImageLink)){
				//check for an "https://" term in the text for the first nine (8) charcters to identify if the input is a link
				$term = substr($changeImageLink, 0, 8);
				
				//check if the term is equal to the "https://"
				if ($term == "https://"){
					$imgLinkOnl = 1; //set true for validation
					$set_img = ", cft_img = '".$changeImageLink."', cft_imgLink = '".$imgLinkOnl."'"; //for preparatory query 
				}else{
					//return values
					echo "<script>alert('Invalid online image link!\\r\\nOnline image link should start with https:// only.');</script>";
					echo "<script>window.history.back(-1);</script>";
					die();
				}
			}
			
			//check for multiple image upload, the online link and local upload
			if ($imgLinkLoc == 1 && $imgLinkOnl == 1){
				//return values
				echo "<script>alert('Multiple image detected.\\r\\nUse only one (1) option (Online Link or Local Upload).');</script>";
				echo "<script>window.history.back(-1);</script>";
				die();
			}
			
			//validate if admin wants to change the more link
			if (!empty($moreLink)){
				$moreLinkBtn = 1;
				$set_more = ", cft_more = '$moreLink', cft_moreLink = '".$moreLinkBtn."'"; //for preparatory query
			}
			
			//validate for local image upload
			if ($imgLinkLoc == 1 && $imgLinkOnl == 0){
				//prepare for upload
				//variable path
				$target_dir = "../images/"; //file path link
				$filename = $_FILES['changeImane']['name']; //current filename
				$target_file = $target_dir.basename($filename); //custome file path
				
				#------------------------------------------------#
				#-- validate for an image upload (image type)----#
				#------------------------------------------------#
				//check for image type
				$allowed_ext = ['jpeg', 'jpg', 'png', 'webp', 'avif']; //	allowed file types
				//get the extension
				$ext = pathinfo($filename, PATHINFO_EXTENSION); // the current document type/extension
				//check if the file uploaded extension is allowed
				if (in_array($ext, $allowed_ext)){
					//upload image
					//				   temp_name				index,			file destination
					if (move_uploaded_file($_FILES['changeImane']['tmp_name'], $target_file)){
						echo "uploading image successful";
					}else{
						echo "error uploading image";
					}
					
				}else{
					//warning error
					echo "<script>alert('Invalid file uploaded.\\r\\nFile is not an image.');</script>";
					echo "<script>window.history.back(-1);</script>";
					die();
				}
			}
			//end validation
			
			//if local upload was used
			if ($imgLinkLoc == 1 && $imgLinkOnl == 0){
				//prepare to upload file locally.
				$target_dir = "../images/"; //is where I want to save my uploads
				$filename = $_FILES['changeImane']['name']; // original file name
				$target_file = $target_dir.basename($filename); //is the file location with filename
				
				//check if the file is an image
				$extension = pathinfo($filename, PATHINFO_EXTENSION); // get the file name, you can use explode function but not practiccal
				//identify the type of image that you want to save
				$allowed_extensions = ['jpg,', 'jpeg', 'png']; // list of allowed extensions
				//check if the uploaded image is in the list of the allowed extensions
				if (in_array($extension, $allowed_extensions)){
					//upload the file, and check if uploading is success
					if (move_uploaded_file($_FILES['changeImane']['tmp_name'], $target_file)){
						//the file was now uploaded
						echo "<script>alert('Image was successully uploaded.');</script>";
					}
				}else{
					echo "<script>alert('Invalid image type.\\r\\nImage type allowed: JPG, JPEG, PNG.');window.history.back(-1);</script>";
					die();
				}
				
			}
		
			$updateDestination = $this->adminModel->updateDestination($name, $desc, $set_img, $set_more, $id);
			
			header('location: ../page/admin.php?subpage=homePage');
			//echo '<script>alert("Message has been deleted!");</script>';
		}
		
	}
?>