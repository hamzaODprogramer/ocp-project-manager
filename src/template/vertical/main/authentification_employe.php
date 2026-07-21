<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
	<script src="../../../node_modules/tippy.js/dist/tippy1.js" ></script>
	<script src="../../../node_modules/tippy.js/dist/tippy2.js" ></script>
    <link rel="icon" href="../../../images/favicon.ico">
    <title>Gestion de compte administrateur</title>
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<script src="../src/js/loader.js"></script>
	<!-- Style-->  
	<link rel="stylesheet" href="../src/css/style.css">
	<link rel="stylesheet" href="../src/css/skin_color.css">
    <style>
		/**{
			color:#96be27;
		}
		a , li , ul ,i,span{
			color: #96be27 !important ;
		}
		a:hover , li:hover , ul:hover , i:hover , span:hover {
			color: black !important ;
		}*/
	</style>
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
  	require_once('menu_admin.php');
	require_once('../../../classes/employe.php');
	require_once('../../../classes/login.php');
	$liste_employes = Employe::SHOW();
	$comptes		= Login::SHOW_ACCOUNT();
  ?>
  <div class="content-wrapper" style="margin-top:100px;">
	<div class="container-full">
		<!-- Content Header (Page header) -->
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Employé</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">authentification</li>
								<li class="breadcrumb-item active" aria-current="page">Employé</li>
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>	  
		<section class="content">
			<div class="row">
				<div class="col-12">
				<div class="box">
					<div class="box-header">
						<h4 class="box-title">Liste des employées</h4>	
					</div>
				<div class="box-body">
					<div class="table-responsive">
					<table id="example1" class="text-fade table table-bordered">
						<thead>		
							<tr class="text-dark">
								<th  style="min-width:190px;width: 190px;">nom</th>
								<th  style="width: 10px !important;">cin</th>
								<th  style="width: 104px;min-width:130px;">nom d'utilisateur</th>
								<th  style="width:200px;">mot de passe</th>
								<th  style="max-width: 100px;width: 100px;">email</th>
								<th  style="min-width: 130px;max-width: 130px;width: 130px;">action</th>
							</tr>		
						</thead>
						<tbody>
							<?php foreach($liste_employes as $employe){ ?>
								<?php foreach($comptes as $compte){ ?>
									<?php if($employe->cin == $compte->cin){ ?>
										<tr>
											<td class="text-dark">
											<img onerror="this.src = '../../../images/error/employe.png' " class="avatar rounded-circle bg-primary-light h-40 w-40" id='image_profile' style="width:40px;border-radius:100%;" src="../../../images/employe/<?= $employe->image ?>" alt="sdf" /> &nbsp;&nbsp; <?= $employe->prenom.' '.$employe->nom ?>
											</td>
											<td><?= $employe->cin ?></td>
											<td id="username" contenteditable ><?= $compte->username ?></td>
											<td id="password" contenteditable ><?= $compte->password ?></td>
											<td><?= $compte->email ?></td>
											<td class="table-action">
												<button onclick="save_account('<?= $employe->cin ?>',this);" id="save" class="btn btn-primary"      data-bs-toggle="modal" data-bs-target="#update"><i class="align-middle" data-feather="save"></i></button>
												<button onclick="send_mail('<?= $employe->prenom.' '.$employe->nom ?>','<?= $compte->email ?>',this  );"    id="send" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#update"><i class="align-middle" data-feather="send"></i></button>
											</td> 
										</tr>
							<?php }}} ?>
						</tbody>
					</table>
				  </div>
			  </div>
			</div>
			</div></section>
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
<!-- ./wrapper -->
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
	<!--  modal email -->
	<div id="email_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">L'e-mail a été envoyé avec succès</h4>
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
						<h4 class="mt-2">L'e-mail n'a pas été envoyé. Il y a une erreur<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<script src="../src/js/vendors.min.js"></script>
	<script src="../src/js/pages/chat-popup.js"></script>
    <script src="../../../assets/icons/feather-icons/feather.min.js"></script>	<script src="../../../assets/vendor_components/datatable/datatables.min.js"></script>
    <script src="../../../assets/vendor_components/tiny-editable/mindmup-editabletable.js"></script>
    <script src="../../../assets/vendor_components/tiny-editable/numeric-input-example.js"></script>
	<script src="../src/js/pages/data-table.jss"></script>
	<!-- edulearn App -->
	<script src="../src/js/demo.js"></script>
	<script src="../src/js/template.js"></script>
	<script src="../src/js/pages/test.js"></script>
	<script>
		function save_account(cin,element){
			let username = element.parentElement.parentElement.children[2].innerText;
			let password = element.parentElement.parentElement.children[3].innerText;
			ajax = new XMLHttpRequest();
			ajax.open('GET','../../../Controllers/C_UPDATE_login_employe.php?cin='+cin+'&username='+username+'&password='+password,true);
			ajax.send();
			ajax.onreadystatechange = function(){
					if (this.readyState === 4 && this.status === 200){
						if(this.responseText=="yes"){
							$('#update_success').modal('show');
						}else{
							$('#update_error').modal('show');
						}
					}
            	}
		}
		function send_mail(nom,email,element){
			let username = element.parentElement.parentElement.children[2].innerText;
			let password = element.parentElement.parentElement.children[3].innerText;
			ajax = new XMLHttpRequest();
			ajax.open('GET','password_employe_email.php?nom='+nom+'&username='+username+'&password='+password+'&email='+email);
			ajax.send();
			ajax.onreadystatechange = function(){
					if (this.readyState === 4 && this.status === 200){
						if(this.responseText.indexOf('success_email_send')){
							$('#email_success').modal('show');
						}else{
							$('#email_error').modal('show');
						}
					}
            	}
		}
		tippy('#save', {
    		content: "<i>Sauvegarder</i>",
     		allowHTML:true,
     		placement:'bottom',
     		duration:'3',// =>3s
     		delay:'1', // le temp nessessaire pour aparaitre de message
		});
		tippy('#send', {
    		content: "<i>Informer l'employé</i>",
     		allowHTML:true,
     		placement:'bottom',
     		duration:'3',// =>3s
     		delay:'1', // le temp nessessaire pour aparaitre de message
		});
		function showNotification(message) {
			const notification = new Notification('OCP | Gestion des projet ', {
			body: message
			});
			notification.show();
		}
		setInterval(function(){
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
	
</body>
</html>