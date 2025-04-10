<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php
	if(isset($_SESSION['admin_id']) || isset($_SESSION['id'])){
	?>
	<meta name="key" content="<?php echo $_ENV['APP_KEY']?>">
	<?php
	}
	?>
	
	<title>Viable Cell Counts</title>

	<!-- Bootstrap css -->
	<style>
		@import url('assets/bootstrap-css/bootstrap.css');
	 </style>
	<!-- Custom css -->
     <style>
		@import url('assets/custom-css/style.css');
	 </style>
	<!-- Bootstrap js -->
	<script type="text/javascript" src="assets/bootstrap-js/bootstrap.js"></script>
	<script src="assets/bootstrap-js/bootstrap.bundle.min.js"></script>
	<!-- Javascript -->
	<script src="assets/jquery/jquery.min.js"></script>
   <script src="handlers/handler.js"></script>
  

	<!-- icon library -->
	<style>
		    @import url('assets/fontawesome-free-6.2.1-web/css/all.min.css');
	@import url('assets/fontawesome-free-6.2.1-web/css/fontawesome.min.css');
	</style>
</head>
<body class="bg-light">

