<?php
	session_start();
	require_once('../../../classes/employe.php');
	require_once('../../../classes/projet.php');
	require_once('../../../classes/page.php');
	$employe 	 = Employe::GET_EMPLOYE_BY_CIN($_SESSION['cin']);
	$projets	 = Employe::SHOW_PROJECT_OF_EMPLOYE($_SESSION['cin']);
	$nouveau	 = Page::LAST_ADD();
	$taches		 = Employe::SHOW_TASK_OF_EMPLOYE($_SESSION['cin']);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
  	<script src="../src/js/collapseBo.js"></script>
  	<script src="../src/js/collapseJQ.js"></script>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="../../../images/favicon.ico">

    <title>table de board</title>
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	  
	<!-- Style-->  
	<link rel="stylesheet" href="../src/css/style.css">
	<link rel="stylesheet" href="../src/css/skin_color.css">
    <style>
	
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
			<li class="dropdown user user-menu">
				<a onclick="window.location.href = 'profile.php' " class="waves-effect waves-light dropdown-toggle w-auto l-h-12 bg-transparent p-0 no-shadow" title="User" data-bs-toggle="dropdown" data-bs-target="#liste_profile">
					<div class="d-flex pt-1 align-items-center">
						<img onerror="this.src = '../../../images/error/employe.png' " src="../../../images/employe/<?= $employe->image ?>" class="avatar rounded-circle bg-primary-light h-40 w-40" alt="" />
					</div>
				</a>
			</li>
			<li class="btn-group d-md-inline-flex d-none">
              <a href="javascript:void(0)" title="skin Change" class="waves-effect skin-toggle waves-light">
			  	<label class="switch">
					<input type="checkbox" data-mainsidebarskin="toggle" id="toggle_left_sidebar_skin">
					<span class="switch-on"><i data-feather="moon"></i></span>
					<span class="switch-off"><i data-feather="sun"></i></span>
				</label>
			  </a>				
            </li>
			<?php include('notification_employe.php') ?>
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
  <?php include('menu_employe.php') ?>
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
				<div class="row mt-20" >
					<div class="box m-10" style="width:98%;">
						<div class="box-header">
							<div class="row">
								<div class="col">
									<h3>Liste des projets</h3>
								</div>
							</div>
						</div>
						<div class="box-body" id="scroll_font" style="max-height:500px;overflow-y:scroll;">
							<?php foreach($projets as $projet){ if(!$projet->etat){ ?>
								<div class="projet">
									<div class="card">
										<div class="row g-0 align-items-center">
											<div class="col-md-2">
												<img onerror="this.src = '../../../images/error/projet.png' " src="../../../images/projet/<?= $projet->image ?>" class="card-img" alt="...">
											</div>
											<div class="col-md-8">
												<div class="card-body">
													<h5 class="card-title fw-600"> <i class="fa fa-folder" aria-hidden="true"></i><?= ' '.$projet->titre ?></h5>
													<p class="card-text text-gray-600"><?= $projet->description ?></p>
													<div class="row">
														<div class="col-md-8"><p class="card-text text-gray-600"><i class="fa fa-calendar" aria-hidden="true"></i><small class="text-muted">&ensp;<?= $projet->date_debut.' ---> '.$projet->date_fin ?></small></p></div>
														<div class="col-md-3" style="margin-left:600px;position:absolute;margin-bottom:30px;"><button onclick="this.innerText == 'afficher les taches' ? this.innerText='masquer les taches' : this.innerText='afficher les taches';" data-toggle="collapse" data-target="#demo<?= $projet->id ?>" class="btn btn-primary">afficher les taches</button></div>
													</div>
													
												</div> <!-- end card-body-->
											</div>
											<center><hr class="w-500"></center>
												
											<div class="collapse p-40" id="demo<?= $projet->id ?>" style="max-height:300px;overflow-y:scroll;">
											  	<?php foreach($taches as $tache){if($tache->id_projet == $projet->id){ ?>
													<div class="timeline timeline-line-dotted">
														<span class="timeline-label">
															<span class="badge px-15 badge-danger-light badge-lg"><?= '# '.$tache->rang ?></span>
														</span>
														<div class="timeline-item">
															<div class="timeline-point timeline-point-success">
																<i class="fa fa-circle"></i>
															</div>
															<div class="timeline-event">
																<div class="timeline-heading">
																	<h4 class="timeline-title"><?= $tache->titre ?></h4>
																</div>
																<div class="timeline-body">
																	<p><?= $tache->description ?></p>
																</div>
																<div class="timeline-footer">
																	<p class="text-end"><i class="fa fa-clock-o" aria-hidden="true"></i><?= ' '.date("H:i", strtotime($tache->heure_debut)).' ---> '.date("H:i", strtotime($tache->heure_fin)) ?></p>
																</div>
															</div>
														</div>
													</div>
												<?php }} ?>
											</div> <!-- end col -->
										</div> <!-- end row-->
									</div>
								</div>
							<?php }} ?>
						</div>
					</div>
				</div>
				<div class="row mb-100">
					<div class="box m-10" style="width:98%;">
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
	
</div><script src="../src/js/collapseBo.js"></script>
  	<script src="../src/js/collapseJQ.js"></script>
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
	</script>
</body>
</html>