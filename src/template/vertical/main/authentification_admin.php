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
    <title>Gestion des comptes employés</title>
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<script src="../src/js/vendors.min.js"></script>
	<!-- Style-->  
	<link rel="stylesheet" href="../src/css/style.css">
	<link rel="stylesheet" href="../src/css/skin_color.css">
  </head>

<body class="hold-transition light-skin sidebar-mini theme-primary fixed ltr">
	
<div class="wrapper">
	<div id="loader"></div>
	
  <header class="main-header">
	<div class="d-flex align-items-center logo-box justify-content-start">	
		<!-- Logo -->
		<a href="index_admin.php" class="logo" style="height: 90px;">
		  <!-- logo-->
		  <div class="logo-mini w-90" style="margin-top: 0px;margin-left:  0px;">
			  <span class="light-logo"><img src="../../../images/download-removebg-preview (4).png" alt="logo"></span>
		  </div>
		  
		</a>	
	</div>   
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
	  <div class="app-menu">
		<ul class="header-megamenu nav">
			<li class="btn-group nav-item">
				<a id="button_menu" href="#" class="waves-effect waves-light nav-link push-btn btn-primary-light ms-0" data-toggle="push-menu" role="button">
					<i data-feather="menu"></i>
			    </a>
			</li>
			
		</ul> 
	  </div>
		
      <div class="navbar-custom-menu r-side">
        <ul class="nav navbar-nav">
			<li class="btn-group d-md-inline-flex d-none">
              <a href="javascript:void(0)" title="skin Change" class="waves-effect skin-toggle waves-light">
			  	<label class="switch">
					<input type="checkbox" data-mainsidebarskin="toggle" id="toggle_left_sidebar_skin">
					<span class="switch-on"><i data-feather="moon"></i></span>
					<span class="switch-off"><i data-feather="sun"></i></span>
				</label>
			  </a>				
            </li>
			<?php include('notification_admin.php') ?>
			<li class="btn-group nav-item d-xl-inline-flex d-none">
				<a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link btn-primary-light svg-bt-icon" title="Full Screen">
					<i data-feather="maximize"></i>
			    </a>
			</li>
			
			<!-- User Account-->		  
          <!-- Control Sidebar Toggle Button -->
          <li class="btn-group nav-item d-xl-inline-flex d-none">
              <a href="#" data-toggle="control-sidebar" title="Setting" class="waves-effect waves-light nav-link btn-primary-light svg-bt-icon me-0">
			  	<i data-feather="sliders"></i>
			  </a>
          </li>
			
        </ul>
      </div>
    </nav>
  </header>
  <?php 
  	include('menu_admin.php');
	require_once('../../../classes/login.php');
	$admin_data = Login::SHOW_ADMIN();
	if(isset($_GET['update_success'])){
		if($_GET['update_success']==1){
			echo "<script type='text/javascript'>
				$(function(){
				$('#update_success').modal('show');});
				</script>";
		}else{
			echo "<script type='text/javascript'>
				$(function(){
				$('#update_error').modal('show');});
			</script>";
		}
	}
  ?>
  <div class="content-wrapper" style="margin-top:100px;">
	<div class="container-full">
		<!-- Content Header (Page header) -->
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Admin</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">authentification</li>
								<li class="breadcrumb-item active" aria-current="page">admin</li>
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>	 
		<section class="content">
        <div class="row">			  
            <div class="col-lg-9 col-12">
                  <div class="box" style="width:550px;">
                    <div class="box-header with-border">
                      <h4 class="box-title" >Modifier les informations du compte administrateur</h4>
                    </div>
                    <!-- /.box-header -->
					
                    <form class="form" method="post" action="../../../controllers/C_UPDATE_login_admin.php" enctype="multipart/form-data">
                        <div class="box-body" >
                        	<div class="form-group" >
								<label class="form-label">nom d'utilisateur</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-user" aria-hidden="true"></i></span>
										<input value="<?= $admin_data->username ?>" name="username" type="text" class="form-control">
									</div>
							</div>
							<div class="form-group">
								<label class="form-label">mot de passe</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-lock" aria-hidden="true"></i></span>
										<input name="password" id="password" type="password" class="form-control">
										<span  class="input-group-text"><i id="eye" class="fa fa-eye-slash" aria-hidden="true"></i></span>
									</div>
							</div>
							<div class="form-group">
								<label class="form-label">email de récupération <small>&ensp;(En cas d'oubli du mot de passe)</small> </label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-envelope" aria-hidden="true"></i></span>
										<input value="<?= $admin_data->email ?>" name="email" type="email" class="form-control">
									</div>
							</div>
						</div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">
                              <i class="ti-save-alt"></i>&nbsp;&nbsp;<span>sauvegarder </span>
                            </button>
                        </div>  
                    </form>
                  </div>
                  <!-- /.box -->			
            </div>  
    </section></div></div> 
	</div>
  </div>
  <!-- Control Sidebar -->
  <aside class="control-sidebar">
	  
	<div class="rpanel-title"><span class="pull-right btn btn-circle btn-danger" data-toggle="control-sidebar"><i class="ion ion-close text-white" ></i></span> </div>  <!-- Create the tabs -->
    <!-- Tab panes -->
    <div class="tab-content mt-50">
      <!-- Home tab content -->
      <div class="tab-pane" id="control-sidebar-home-tab">
      </div>
      <!-- /.tab-pane -->
      <!-- Settings tab content -->
      <div class="tab-pane" id="control-sidebar-settings-tab">
      </div>
      <!-- /.tab-pane -->
    </div>
  </aside>
  <!-- /.control-sidebar -->
  
  <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>	
	
</div>
	<div id="update_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">Les informations de compte a été modifier avec succès</h4>
						<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<div id="update_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-danger">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-times-circle-o fs-36"></i>
						<h4 class="mt-2">les information de compte n'a pas été modifier. Il y a une erreur<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<script>
		document.getElementById('eye').onclick =  function (){
			var password = document.getElementById('password');
			var eye 	 = document.getElementById('eye');
			if(password.type == 'password' ){
				password.type = 'text';
				eye.className = 'fa fa-eye';
			}else{
				password.type = 'password';
				eye.className = 'fa fa-eye-slash';
			}
		}
	</script>
	<script src="../src/js/vendors.min.js"></script>
	<script src="../src/js/pages/chat-popup.js"></script>
    <script src="../../../assets/icons/feather-icons/feather.min.js"></script>
	
	<script src="../../../assets/vendor_components/apexcharts-bundle/dist/apexcharts.js"></script>
	<script src="../../../assets/vendor_components/moment/min/moment.min.js"></script>
	<script src="../../../assets/vendor_components/bootstrap-daterangepicker/daterangepicker.js"></script>	
	<!-- edulearn App -->
	<script src="../src/js/demo.js"></script>
	<script src="../src/js/template.js"></script>
	<script src="../src/js/pages/dashboard.js"></script>
	<script>
		setInterval(function(){
			function showNotification(message) {
				const notification = new Notification('OCP | Gestion des projet ', {
				body: message
				});
				notification.show();
			}
			$(document).ready(function(){
				$.ajax({
					type: "GET",
					url: "../../../controllers/C_DISPLAY_LAST_notification_admin.php",
					dataType: "json",
					success: function (response) {
						var old_id = localStorage.getItem('id_notification');
						if (old_id == null) {
						localStorage.setItem('id_notification', response[0]);
						showNotification(response[1]);
						} else {
						if (localStorage.getItem('id_notification') < response[0]) {
							localStorage.setItem('id_notification', response[0]);
							showNotification(response[1]);
						}
						}
					}
				});
			})
			
		},4000)
	</script>
	<script>
		var nav = document.getElementsByClassName('navbar navbar-static-top')[0] ;
		document.getElementById('button_menu').onclick = function () { 
			console.log(nav.getBoundingClientRect().width)
		}
	</script>
</body>
</html>