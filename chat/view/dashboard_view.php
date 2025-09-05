<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
	<head>
		<title>Dashboard Template · Bootstrap v5.3</title>
		<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
	</head>
	<body>
		<div class="container">
			<div class="row" >
				<div class="col-xl-12" style="height: 60vh; border: solid black 1px; overflow:scroll;" id="messages_container">
				
					<?php foreach($chat as $text):?>
					<div class="row" >
						<?php if($text['user_id'] == $_SESSION['user_id']): ?>
							<div class="col-xl-6">
							</div>
							<div class="card text-white bg-primary mb-3" style="max-width: 18rem;">
							  <div class="card-header"><?=$text['username']?></div>
							  <div class="card-body">
								<p class="card-text"><?=$text['message']?></p>
							  </div>
							</div>
						<?php else: ?>
							<div class="card text-white bg-secondary mb-3" style="max-width: 18rem;">
							  <div class="card-header"><?=$text['username']?></div>
							  <div class="card-body">
								<p class="card-text"><?=$text['message']?></p>
							  </div>
							</div>							
							<div class="col-xl-6">
							</div>
						<?php endif; ?>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="row" id="message_container">
				<div class="col-xl-12">
					<textarea name="message" class="form-control" placeholder="Enter message" id="message"></textarea>
					<button type="button" class="btn btn-primary" id="send">Send </button>
				</div>
			</div>
		</div>							
		<script src="../assets/js/jquery.js"></script>
		<script src="../assets/js/dashboard.js"></script>
	</body>
</html>