<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="../../../images/favicon.ico">
	<script src="../src/js/vendors.min.js"></script>
    <title>Ajouter un projet</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<script src="../src/js/loader.js"></script>
	<!-- Style-->  
	<link rel="stylesheet" href="../src/css/style.css?v=<?php echo time(); ?>">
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
				<a href="#" class="waves-effect waves-light nav-link push-btn btn-primary-light ms-0" data-toggle="push-menu" role="button">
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
  	include('menu_admin.php') ;
	require_once('../../../classes/employe.php');
	$liste = Employe::SHOW();
	if(isset($_GET['success'])){
		if($_GET['success'] == 1){
			echo "<script type='text/javascript'>
				$(function(){
				$('#add_success').modal('show');});
				</script>";
		}else{
			echo "<script type='text/javascript'>
				$(function(){
				$('#add_error').modal('show');});
			</script>";
		}
	}
  ?>
  <div class="content-wrapper" >
    <div class="container-full" style="margin-top:30px;">
      <!-- Content Header (Page header) -->	  
      <div class="content-header">
          <div class="d-flex align-items-center">
              <div class="me-auto">
                  <h4 class="page-title">Ajouter un projet</h4>
                  <div class="d-inline-block align-items-center">
                      <nav>
                          <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">projet</li>
                            <li class="breadcrumb-item active" aria-current="page">ajouter un projet</li>
                          </ol>
                      </nav>
                  </div>
              </div>
          </div>
      </div>
      <section class="content">
        <div class="row">			  
            <div class="col-lg-9 col-12">
                  <div class="box">
                    <div class="box-header with-border">
                      <h4 class="box-title" >Formulaire d'ajout de projet</h4>
					  <?php if(isset($_GET['validation'])){ ?>
						<div class="box box-warning-light mt-20" id="validation">
							<div class="box-header">
								<h4 class="box-title text-warning"><strong>Formulaire invalide</strong></h4>
								<div class="box-tools pull-right">					
									<ul class="box-controls">
									<li><a class="btn-close" onclick="$('#validation').hide()"></a></li>
									</ul>
								</div>
							</div>
							<div class="box-body">
								<?php echo unserialize(urldecode($_GET['validation']))['date_debut'] ?><br>
								<?php echo unserialize(urldecode($_GET['validation']))['date_up'] ?><br>
							</div>
						</div>
					  <?php } ?>
                    </div>
                    <!-- /.box-header -->
					
                    <form class="form" method="post" action="../../../controllers/C_ADD_projet.php" enctype="multipart/form-data">
                        <div class="box-body">
                        	<div class="form-group">
								<label class="form-label">titre</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-text-height" aria-hidden="true"></i></span>
										<input name="titre" type="text" class="form-control" required>
									</div>
							</div>
							<div class="form-group">
								<label class="form-label">image</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-image" aria-hidden="true"></i></span>
										<input name="image" accept=".png,.jpeg,.jpg" type="file" class="form-control">
									</div>
							</div>
							<div class="row">
								<div class="col">
									<div class="form-group">
										<label class="form-label">date de début </label>
											<div class="input-group mb-3">
												<span class="input-group-text"><i class="fa fa-calendar" aria-hidden="true"></i></span>
												<input  name="date_debut" type="date" class="form-control" required>
											</div>
									</div>
								</div>
								<div class="col">
									<div class="form-group">
										<label class="form-label">date de fin </label>
											<div class="input-group mb-3">
												<span class="input-group-text"><i class="fa fa-calendar" aria-hidden="true"></i></span>
												<input name="date_fin" type="date" class="form-control" required>
											</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col">
									<div class="form-group">
										<label class="form-label">budget</label>
											<div class="input-group mb-3">
												<span class="input-group-text"><i class="fa fa-money" aria-hidden="true"></i></span>
												<input min="0" name="budget" type="number" class="form-control" required>
											</div>
									</div>
								</div>
								<div class="col">
									<div class="form-group">
										<label class="form-label">chef de projet</label>
											<div class="input-group mb-3">
												<select name="chef" class="select2 form-control" >
													<?php foreach($liste as $employe){ ?>
													<option value="<?= $employe->cin ?>" ><?= $employe->cin.' | '.$employe->prenom.' '.$employe->nom ?></option>
													<?php } ?>
												</select>
											</div>
									</div>
								</div>
							</div>
							
							<div class="form-group">
								<label class="form-label">description</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-info" aria-hidden="true"></i></span>
										<textarea name="description" style="height:100px;" id="desc_projet" class="form-control" required></textarea>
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
  <!-- Side panel -->   
  <!-- quick_user_toggle -->
  <!-- /quick_user_toggle --> 
    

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
	<div id="add_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">Le projet a été ajouté</h4>
						<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<div id="add_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-danger">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-times-circle-o fs-36"></i>
						<h4 class="mt-2">Le projet n'a pas été ajouté. Il y a une erreur<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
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
	<script src="../src/js/vendors.min.js"></script>
	<script src="../src/js/pages/chat-popup.js"></script>
    <script src="../../../assets/icons/feather-icons/feather.min.js"></script>
	<script src="../../../assets/vendor_components/select2/dist/js/select2.full.js"></script>
	<script src="../../../assets/vendor_components/apexcharts-bundle/dist/apexcharts.js"></script>
	<script src="../../../assets/vendor_components/moment/min/moment.min.js"></script>
	<!-- edulearn App -->
	<script src="../src/js/pages/dashboard.js"></script>
	<script src="../src/js/vendors.min.js"></script>
	<script src="../src/js/pages/chat-popup.js"></script>
    <script src="../../../assets/icons/feather-icons/feather.min.js"></script>	
	<script src="../../../assets/vendor_components/bootstrap-select/dist/js/bootstrap-select.js"></script>
	<script src="../../../assets/vendor_components/select2/dist/js/select2.full.js"></script>
	<!-- edulearn App -->
	<script src="../src/js/demo.js"></script>
	<script src="../src/js/template.js"></script>	
	<script src="../src/js/pages/advanced-form-element.js"></script>


</body>
</html>