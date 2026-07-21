<?php error_reporting (E_ALL ^ E_NOTICE);
try {
?>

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
    <title>Ajouter un employé</title>
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<script src="../src/js/vendors.min.js"></script>
	<!-- edulearn App -->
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
			<?php include_once('notification_admin.php') ?>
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
  <div class="control-sidebar-bg"></div>	
	<!-- MODALS -->
	
</div>
  <?php 
  	include('menu_admin.php') ;
	require_once('../../../classes/employe.php');
	$liste_ville = Employe::LIST_CITY();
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
                  <h4 class="page-title">Ajouter un employé</h4>
                  <div class="d-inline-block align-items-center">
                      <nav>
                          <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">employé</li>
                            <li class="breadcrumb-item active" aria-current="page">ajouter un employé</li>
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
                      <h4 class="box-title" >Formulaire d'ajout d'employé</h4><br>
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
								<?php echo unserialize(urldecode($_GET['validation']))['date_naissance'] ?><br>
								<?php echo unserialize(urldecode($_GET['validation']))['max_telephone'] ?><br>
								<?php echo unserialize(urldecode($_GET['validation']))['min_telephone'] ?>
							</div>
						</div>
					  <?php } ?>
					</div>
                    <!-- /.box-header -->
					
                    <form class="form" method="post" action="../../../controllers/C_ADD_employe.php" enctype="multipart/form-data">
                        <div class="box-body">
							<div class="row">
							<div class="col-md-6">
                        	<div class="form-group">
								<label class="form-label">cin</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-id-card"></i></span>
										<input name="cin" type="text" class="form-control" required>
									</div>
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">poste</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-briefcase"></i></span>
										<input name="poste" type="text" class="form-control" required>
									</div>
							</div>
							</div>
							</div>
							<div class="row">
							<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">nom</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-user"></i></span>
										<input name="nom" type="text" class="form-control" required>
									</div>
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">prenom</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-user"></i></span>
										<input name="prenom" type="text" class="form-control" required>
									</div>
							</div>
							</div>
							</div>
							<div class="row">
							<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">image</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-image"></i></span>
										<input name="image" type="file" class="form-control" accept=".png,.jpg,.jpeg">
									</div>
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">sex</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-mars" aria-hidden="true"></i></span>
										<select name="sex" id="" class="form-control custom-select">
											<option value="homme">homme</option>
											<option value="femme">femme</option>
										</select>
									</div>
							</div>
							</div>
							</div>
							<div class="row">
							<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">date de naissance </label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-calendar"></i></span>
										<input name="date" type="date" class="form-control" required>
									</div>
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">lieu de naissance </label>
									<div class="input-group mb-3">
										<select name="lieu" class="form-control select2" style="width:100%;" required>
											<?php while($row = $liste_ville->fetch()){ ?>
												<option value="<?= $row['ville'] ?>" ><?= $row['ville'] ?></option>
											<?php } ?>
										</select>
									</div>
							</div>
							</div>
							</div>
							<div class="row">
							<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">numéro de telephone</label>
									<div class="input-group mb-3">
										<span class="input-group-text">+212</span>
										<input name="telephone" type="number"  class="form-control" required>
									</div>
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">email</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-envelope" ></i></span>
										<input name="email" type="email" class="form-control" required>
									</div>
							</div>
							</div>
						    </div>
							<div class="form-group">
								<label class="form-label">adresse</label>
									<div class="input-group mb-3">
										<span class="input-group-text"><i class="fa fa-map" aria-hidden="true"></i></span>
										<textarea name="adresse" class="form-control" style="max-height:53px;min-height:53px;height:53px;" required></textarea>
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
  <div class="modal modal-light fade" id="quick_user_toggle" tabindex="-1">
	  <div class="modal-dialog">
		<div class="modal-content slim-scroll3">
		  <div class="modal-body p-30 bg-white">
			<div class="d-flex align-items-center justify-content-between pb-30">
				<h4 class="m-0">User Profile
				<small class="text-fade fs-12 ms-5">12 messages</small></h4>
				<a href="#" class="btn btn-icon btn-danger-light btn-sm no-shadow" data-bs-dismiss="modal">
					<span class="fa fa-close"></span>
				</a>
			</div>
            <div>
                <div class="d-flex flex-row">
                    <div class=""><img src="../../../images/avatar/avatar-13.png" alt="user" class="rounded bg-danger-light w-150" width="100"></div>
                    <div class="ps-20">
                        <h5 class="mb-0">Nil Yeager</h5>
                        <p class="my-5 text-fade">Manager</p>
                        <a href="mailto:dummy@gmail.com"><span class="icon-Mail-notification me-5 text-success"><span class="path1"></span><span class="path2"></span></span> dummy@gmail.com</a>
                        <button class="btn btn-success-light btn-sm mt-5"><i class="ti-plus"></i> Follow</button>
                    </div>
                </div>
			</div>
              <div class="dropdown-divider my-30"></div>
              <div>
                <div class="d-flex align-items-center mb-30">
                    <div class="me-15 bg-primary-light h-50 w-50 l-h-60 rounded text-center">
                          <span class="icon-Library fs-24"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                        <a href="extra_profile.html" class="text-dark hover-primary mb-1 fs-16">My Profile</a>
                        <span class="text-fade">Account settings and more</span>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-30">
                    <div class="me-15 bg-danger-light h-50 w-50 l-h-60 rounded text-center">
                        <span class="icon-Write fs-24"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                        <a href="mailbox.html" class="text-dark hover-danger mb-1 fs-16">My Messages</a>
                        <span class="text-fade">Inbox and tasks</span>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-30">
                    <div class="me-15 bg-success-light h-50 w-50 l-h-60 rounded text-center">
                        <span class="icon-Group-chat fs-24"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                        <a href="setting.html" class="text-dark hover-success mb-1 fs-16">Settings</a>
                        <span class="text-fade">Accout Settings</span>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-30">
                    <div class="me-15 bg-info-light h-50 w-50 l-h-60 rounded text-center">
                        <span class="icon-Attachment1 fs-24"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                        <a href="extra_taskboard.html" class="text-dark hover-info mb-1 fs-16">Project</a>
                        <span class="text-fade">latest tasks and projects</span>
                    </div>
                </div>
              </div>
              <div class="dropdown-divider my-30"></div>
              <div>
                <div class="media-list">
                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">10:10</h4>
                      <div class="media-body ps-15 bs-5 rounded border-primary">
                        <p>Morbi quis ex eu arcu auctor sagittis.</p>
                        <span class="text-fade">by Johne</span>
                      </div>
                    </a>

                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">08:40</h4>
                      <div class="media-body ps-15 bs-5 rounded border-success">
                        <p>Proin iaculis eros non odio ornare efficitur.</p>
                        <span class="text-fade">by Amla</span>
                      </div>
                    </a>

                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">07:10</h4>
                      <div class="media-body ps-15 bs-5 rounded border-info">
                        <p>In mattis mi ut posuere consectetur.</p>
                        <span class="text-fade">by Josef</span>
                      </div>
                    </a>

                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">01:15</h4>
                      <div class="media-body ps-15 bs-5 rounded border-danger">
                        <p>Morbi quis ex eu arcu auctor sagittis.</p>
                        <span class="text-fade">by Rima</span>
                      </div>
                    </a>

                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">23:12</h4>
                      <div class="media-body ps-15 bs-5 rounded border-warning">
                        <p>Morbi quis ex eu arcu auctor sagittis.</p>
                        <span class="text-fade">by Alaxa</span>
                      </div>
                    </a>
                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">10:10</h4>
                      <div class="media-body ps-15 bs-5 rounded border-primary">
                        <p>Morbi quis ex eu arcu auctor sagittis.</p>
                        <span class="text-fade">by Johne</span>
                      </div>
                    </a>

                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">08:40</h4>
                      <div class="media-body ps-15 bs-5 rounded border-success">
                        <p>Proin iaculis eros non odio ornare efficitur.</p>
                        <span class="text-fade">by Amla</span>
                      </div>
                    </a>

                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">07:10</h4>
                      <div class="media-body ps-15 bs-5 rounded border-info">
                        <p>In mattis mi ut posuere consectetur.</p>
                        <span class="text-fade">by Josef</span>
                      </div>
                    </a>

                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">01:15</h4>
                      <div class="media-body ps-15 bs-5 rounded border-danger">
                        <p>Morbi quis ex eu arcu auctor sagittis.</p>
                        <span class="text-fade">by Rima</span>
                      </div>
                    </a>

                    <a class="media media-single px-0" href="#">
                      <h4 class="w-50 text-gray fw-500">23:12</h4>
                      <div class="media-body ps-15 bs-5 rounded border-warning">
                        <p>Morbi quis ex eu arcu auctor sagittis.</p>
                        <span class="text-fade">by Alaxa</span>
                      </div>
                    </a>
                  </div>
            </div>
		  </div>
		</div>
	  </div>
  </div>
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
  <div id="add_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">L'employé a été ajouté</h4>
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
						<h4 class="mt-2">L'employé n'a pas été ajouté. Il y a une erreur<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
<!-- ./wrapper -->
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
</div>
</body>
</html>
<?php
} catch (\Throwable $th) {
	//throw $th;
}
?>