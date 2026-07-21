<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="../../../images/favicon.ico">
	<script src="../src/js/loader.js"></script>
    <title>authentification</title>
	<script src="../src/js/vendors.min.js"></script>
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<!-- Style-->
	<link rel="stylesheet" href="../src/css/style.css">
	<link rel="stylesheet" href="../src/css/skin_color.css">	
</head>
<?php
	if(isset($_GET['email_success'])){
		if($_GET['email_success']){
			echo "<script type='text/javascript'>
				$(function(){
				$('#email_success').modal('show');});
				</script>";
		}else{
			echo "<script type='text/javascript'>
				$(function(){
				$('#email_error').modal('show');});
			</script>";
		}
	}
	if(isset($_GET['success'])){
		if($_GET['success']==0){
			echo "<script type='text/javascript'>
				$(function(){
				$('#login_error').modal('show');});
				</script>";
		}
	}
?>
<body class="hold-transition theme-primary bg-img" style="width:100%;">
<div class="wrapper">
<div id="loader"></div>
	<div class="container h-p100" style="width:100%;">
		<div class="row align-items-center justify-content-md-center h-p100" style="width:100%;">	
		  <form action="../../../controllers/C_AUTH_employe.php" method="post">
			<div class="col" style="width:100%;">
				<div class="row justify-content-center g-0" style="width:100%;">
					<div class="col-lg-5 col-md-5 col-12">
						<div class="bg-white rounded10 shadow-lg">
							<div class="content-top-agile p-20 pb-0">
								<img src="../../../images/login.jpeg" class="w-120"  alt="">
								<p class="mb-0 mt-10 text-center" style="color:#96be00;">Connectez-vous à votre compte</p>							
							</div>
							<div class="p-40">
									<div class="form-group">
										<div class="input-group mb-3">
											<span class="input-group-text bg-transparent"><i class="text-fade ti-user"></i></span>
											<input name="username" type="text" class="form-control ps-15 bg-transparent" placeholder="Username" style="color:#96be00;">
										</div>
									</div>
									<div class="form-group">
										<div class="input-group mb-3">
											<span class="input-group-text  bg-transparent"><i class="text-fade ti-lock"></i></span>
											<input name="password" type="password" class="form-control ps-15 bg-transparent" placeholder="Password" style="color:#96be00;">
										</div>
									</div>
                                    <div class="form-group">
										<div class="input-group mb-3">
											<span class="input-group-text  bg-transparent"><img style="width:14px;" src="../../../images/valise.png" alt="" srcset=""></span>
                                            <select name="type" id="type" class="form-control ps-15 bg-transparent" style="color:#96be00;" >
                                                <option class="form-control ps-15 bg-transparent" value="employe">employé</option>
                                                <option class="form-control ps-15 bg-transparent" value="admin">admin</option>
                                            </select>
										</div>
									</div>
									  <div class="row">
										<!-- /.col -->
										<div class="col-6">
											<div class="fog-pwd text-start">
												<a onclick="reset_account()" id="forgot" class="fw-500 hover-primary " style="color:#96be00;cursor:pointer;" ><i class="ion ion-locked"></i> mot de passe oublié ?</a><br>
											</div>
										</div>
										<!-- /.col -->
										<div class="col-12 text-center">
										  <button type="submit" class="btn w-p100 mt-10" style="background-color:#96be00;color:white;">s'identifier</button>
										</div>
										<!-- /.col -->
									  </div>
							</div>						
						</div>
					</div>
				</div>
			</div>
	      </form>
		</div>
	</div>
	<!--       login        -->
	<div id="login_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-danger">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-times-circle-o fs-36"></i>
						<h4 class="mt-2">nom de l'utilisateur ou mot de passe incorrect<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<!--  email -->
	<div id="email_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">Les informations de compte ont été envoyées à votre adresse e-mail</h4>
						<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	
	<div id="email_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-danger">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-times-circle-o fs-36"></i>
						<h4 class="mt-2">Cet e-mail est introuvable dans le système<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<div id="connexion" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-danger">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-times-circle-o fs-36"></i>
						<h4 class="mt-2">Vous êtes maintenant hors ligne, réessayez<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<!-- Vendor JS -->
	<script src="../src/js/vendors.min.js"></script>
	<script src="../src/js/pages/chat-popup.js"></script>
    <script src="../../../assets/icons/feather-icons/feather.min.js"></script>	
	<script>
		function reset_account(){
			if('<?= @fsockopen("www.google.com", 80) ?>' != '' ){
				var type = document.getElementById('type').value
				window.location.href = "oblier_pwd.php?type="+type;
			}else{
				$('#connexion').modal('show');
			}
		}
	</script>
	</div>
</body>

</html>

