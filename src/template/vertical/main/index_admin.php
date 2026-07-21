<?php
	require_once('../../../classes/page.php');
	$statistique = Page::STATISTICS();
	$nouveau	 = Page::LAST_ADD();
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

    <title>tableau de bord</title>
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<script src="../src/js/loader.js"></script>
	<!-- Style-->  
	<link rel="stylesheet" href="../src/css/style.css">
	<link rel="stylesheet" href="../src/css/skin_color.css">
    <style>
		/*{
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
		<a href="index.php" class="logo" style="height: 90px;">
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
  <?php include('menu_admin.php') ?>
  <div class="content-wrapper" style="margin-top:70px;">
	<div class="container-full">
		<!-- Content Header (Page header) -->
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title"> tableau de bord</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page"> tableau de bord</li>
							</ol>
						</nav>
					</div>
				</div></div>
				<div class="row mt-30">
					<div class="col">
						<div class="box box-body bg-primary">
						<div class="flexbox">
							<i class="fa fa-user fs-50" aria-hidden="true"></i><span class="path1"></span><span class="path2"></span></span>
							<span class="fs-40 fw-200"><?= $statistique['nombre_employe'] ?></span>
						</div>
						<div class="text-end">Employes</div>
						</div>
					</div>
					<div class="col">
						<div class="box box-body bg-success">
						<div class="flexbox">
							<i class="fa fa-folder fs-45"></i><span class="path1"></span><span class="path2"></span></span>
							<span class="fs-40 fw-200"><?= $statistique['nombre_projet'] ?></span>
						</div>
						<div class="text-end">Projets</div>
						</div>
					</div>
					<div class="col">
						<div class="box box-body bg-warning">
						<div class="flexbox">
							<i class="fa fa-file-text fs-45"></i><span class="path1"></span><span class="path2"></span></span>
							<span class="fs-40 fw-200"><?= $statistique['nombre_rapport'] ?></span>
						</div>
						<div class="text-end">Rapports</div>
						</div>
					</div>
					<div class="col">
						<div class="box box-body bg-info">
						<div class="flexbox">
							<span class="icon-Group-chat fs-40"><span class="path1"></span><span class="path2"></span></span>
							<span class="fs-40 fw-200"><?= $statistique['nombre_message'] ?></span>
						</div>
						<div class="text-end">Messages</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-8">
						<div class="box p-10">
							<div class="box-header">
								<h3 class="box-title">Nombre des projets <?= date('Y') ?></h3>
							</div>
							<canvas id="number_project"></canvas>
						</div>
					</div>
					<div class="col-4">
						<div class="box p-10">
							<div class="box-header">
								<h3 class="box-title">Sexe des employés </h3>
							</div>
							<canvas class="mt-20" id="number_gender"></canvas>
						</div>
					</div>
				</div>
				<div class="row mb-100">
					<div class="box m-10" style="width:98%;" >
						<div class="box-header">
							<h3 class="box-title">Derniers ajouts</h3>
						</div>
						<div class="row" >
							<div class="col">
								<div class="media bar-0">
								  <span class="avatar avatar-lg bg-primary-light rounded"><i class="fa fa-user"></i></span>
								  <div class="media-body">
									<p class="d-flex align-items-center justify-content-between">
									  <a class="hover-success fs-16" href="#">nouveau employé</a>
									  <span class="text-fade fs-12"><?= date("Y/m/d - H:i",strtotime($nouveau['employe']['date'])) ?></span>
									</p>
									<p class="text-fade"><span class="d-xxxl-inline-block d-none"> </span><?= $nouveau['employe']['description'] ?></p>
								  </div>
								</div>
							</div>
							<div class="col">
								<div class="media bar-0">
								  <span class="avatar avatar-lg bg-danger-light rounded"><i class="fa fa-folder"></i></span>
								  <div class="media-body">
									<p class="d-flex align-items-center justify-content-between">
									  <a class="hover-success fs-16" href="#">nouveau projet</a>
									  <span class="text-fade fs-12"><?= date("Y/m/d - H:i",strtotime($nouveau['projet']['date'])) ?></span>
									</p>
									<p class="text-fade"><?= $nouveau['projet']['description']?><span class="d-xxxl-inline-block d-none"> distracted by the readable</span></p>
								  </div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col">
								<div class="media bar-0">
								  <span class="avatar avatar-lg bg-info-light rounded"><i class="fa fa-tasks"></i></span>
								  <div class="media-body">
									<p class="d-flex align-items-center justify-content-between">
									  <a class="hover-success fs-16" href="#">nouveau tâche</a>
									  <span class="text-fade fs-12"><?= date("Y/m/d - H:i",strtotime($nouveau['projet']['date'])) ?></span>
									</p>
									<p class="text-fade"><?= $nouveau['tache']['description']?><span class="d-xxxl-inline-block d-none"> </span></p>
								  </div>
								</div>
							</div>
							<div class="col">
								<div class="media bar-0">
								 <span class="avatar avatar-lg bg-success-light rounded"><i class="fa fa-file-text"></i></span>
								  <div class="media-body">
									<p class="d-flex align-items-center justify-content-between">
									  <a class="hover-success fs-16" href="#">nouveau rapport</a>
									  <span class="text-fade fs-12"><?= date("Y/m/d - H:i",strtotime($nouveau['projet']['date'])) ?></span>
									</p>
									<p class="text-fade"><?= $nouveau['rapport']['description']?><span class="d-xxxl-inline-block d-none"> distracted by the readable</span></p>
								  </div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>	  
	</div>
  </div>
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
  <div class="control-sidebar-bg"></div>	
	
</div>
<!-- ./wrapper -->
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
	<script src="../src/js/pages/statistic.js"></script>
	<script src="../src/js/pages/chart.js"></script>
	<script>
		window.onload = function(){
			window.resizeTo(window.screen.availWidth,window.screen.availHeight);
		}
	</script>
	<script>
		/***********************   nombre des projets   *******************************************
		******************************************************************************************/ 
		const nb_project = document.getElementById('number_project');
		new Chart(nb_project, {
			type: 'bar',
			data: {
			labels: ['janv', 'févr', 'mars', 'avr', 'mai', 'juin','juil','août','sept','oct','nov','déc'],
			datasets: [{
				label: 'nombre des projets',
				data: [
					<?= $statistique['statistique_proje']['jan'] ?>,
					<?= $statistique['statistique_proje']['fev'] ?>,
					<?= $statistique['statistique_proje']['mar'] ?>,
					<?= $statistique['statistique_proje']['avr'] ?>,
					<?= $statistique['statistique_proje']['mai'] ?>,
					<?= $statistique['statistique_proje']['jui'] ?>,
					<?= $statistique['statistique_proje']['jul'] ?>,
					<?= $statistique['statistique_proje']['aou'] ?>,
					<?= $statistique['statistique_proje']['sep'] ?>,
					<?= $statistique['statistique_proje']['oct'] ?>,
					<?= $statistique['statistique_proje']['nov'] ?>,
					<?= $statistique['statistique_proje']['dec'] ?>
				],
				borderWidth: 1
			}]
			},
			options: {
			scales: {
				y: {
				beginAtZero: true
				}
			}
			}
		});
		/***********************   nombre des gender   *******************************************
		******************************************************************************************/ 
		const nb_gender = document.getElementById('number_gender');
		new Chart(nb_gender, {
			type: 'doughnut',
			data: {
			labels: ['homme', 'femme'],
			datasets: [{
				data: ['<?= intval($statistique['nombre_homme']) ?>','<?= intval($statistique['nombre_femme']) ?>'],
				borderWidth: 0
			}]
			},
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