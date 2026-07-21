<?php
	session_start();
	require_once('../../../classes/employe.php');
	require_once('../../../classes/projet.php');
	$contacts		 = Employe::SHOW();
	$employe 	     = Employe::GET_EMPLOYE_BY_CIN($_SESSION['cin']);
	$projets 		 = Employe::SHOW_PROJECT_OF_EMPLOYE($_SESSION['cin']);
	$history_projets = Employe::HISTORY_PROJECT($_SESSION['cin']);
	$taches			 = Employe::SHOW_TASK_OF_EMPLOYE($_SESSION['cin']);
	$history_taches  = Employe::HISTORY_TASK($_SESSION['cin']);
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

    <title>profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<script src="../src/js/loader.js"></script>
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
		<a href="index_employe.php" class="logo" style="height: 90px;">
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
	  <!----------------------------------   Profile Icon    -------------------------------------------->
      <div class="navbar-custom-menu r-side">
        <ul class="nav navbar-nav">
			<li class="dropdown user user-menu">
				<a class="waves-effect waves-light dropdown-toggle w-auto l-h-12 bg-transparent p-0 no-shadow" title="User" data-bs-toggle="dropdown" data-bs-target="#liste_profile">
					<div class="d-flex pt-1 align-items-center">
						<img src="../../../images/employe/<?= $employe->image ?>" class="avatar rounded-circle bg-primary-light h-40 w-40" alt="" />
					</div>
				</a>
			</li>
			<div id="liste_profile" class="dropdown-menu">
					<a class="dropdown-item my-5" href="#"><img class="w-20 rounded me-10" src="../../../images/svg-icon/usa.svg" alt=""> English</a>
					<a class="dropdown-item my-5" href="#"><img class="w-20 rounded me-10" src="../../../images/svg-icon/spain.svg" alt=""> Spanish</a>
					<a class="dropdown-item my-5" href="#"><img class="w-20 rounded me-10" src="../../../images/svg-icon/ger.svg" alt=""> German</a>
					<a class="dropdown-item my-5" href="#"><img class="w-20 rounded me-10" src="../../../images/svg-icon/jap.svg" alt=""> Japanese</a>
					<a class="dropdown-item my-5" href="#"><img class="w-20 rounded me-10" src="../../../images/svg-icon/fra.svg" alt=""> French</a>
			</div>
			<!------------------------------------------------------------------------------>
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
  <div class="content-wrapper"  >
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header" style="margin-top:30px;">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Profile</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item active" aria-current="page">Profile</li>
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>

		<!-- Main content -->
		<section class="content">
			<div class="row">
				<div class="col-xl-4 col-lg-5">
					<div class="card text-center">
						<div class="card-body">
							<img onerror="this.src = '../../../images/error/employe.png' " src="../../../images/employe/<?= $employe->image ?>" class="bg-light w-100 h-100 rounded-circle avatar-lg img-thumbnail" alt="profile-image">

							<h4 class="mb-0 mt-2"><?= $employe->prenom.' '.$employe->nom ?></h4>
							<p class="text-muted fs-14"><?= $employe->poste ?></p>

							
							<div class="text-start mt-50">
								<p class="header-title mb-2"><strong>CIN : </strong><span class="ms-2"><?= $employe->cin ?></span> </p>

								<p class="header-title mb-2"><strong>Nom : </strong><span class="ms-2"><?= $employe->nom ?></span> </p>
								<p class="text-muted mb-2 "><strong class="text-dark">Prenom : </strong> <span class="ms-2"><?= $employe->prenom ?></span></p>

								<p class="text-muted mb-2 "><strong class="text-dark">Telephone : </strong><span class="ms-2"><?= $employe->telephone ?></span></p>
								<p class="text-muted mb-2 "><strong class="text-dark">Né : </strong> <span class="ms-2 "><?= $employe->date.' / '.$employe->lieu ?></span></p>

								<p class="text-muted mb-2 "><strong class="text-dark">Email : </strong> <span class="ms-2 "><?= $employe->email ?></span></p>

								<p class="text-muted mb-1 "><strong class="text-dark">Adresse :</strong> <span class="ms-2"><?= $employe->adresse ?></span></p>
							</div>
						</div> <!-- end card-body -->
					</div> <!-- end card -->

					<!-- Messages-->
					<div class="card" style="height: 280px;max-height:280px;">
						<div class="card-body" style="overflow-y:scroll;" id="scroll_font">
							<h4 class="header-title mb-3">Contact</h4>
							<?php foreach($contacts as $contact){ ?>
								<div>
									<div class="d-flex align-items-center mb-30">
										<div class="me-15">
											<img onerror="this.src = '../../../images/error/employe.png' " src="../../../images/employe/<?= $contact->image ?>" class="bg-primary-light avatar avatar-lg rounded-circle" alt="">
										</div>
										<div class="d-flex flex-column flex-grow-1">
											<a href="#" class="text-dark hover-primary mb-1 fs-16"><?= $contact->prenom.' '.$contact->nom ?></a>
											<span class="text-mute fs-12"><?= $contact->poste ?></span>
										</div>
									</div>
								</div>
						    <?php } ?>
						</div> <!-- end card-body-->
					</div> <!-- end card-->

				</div> <!-- end col-->

				<div class="col-xl-8 col-lg-7">
					<div class="card">
						<div class="card-body">
							<ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
								<li class="nav-item">
									<a href="#aboutme" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
										Projets
									</a>
								</li>
								<li class="nav-item">
									<a href="#timelinest" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0 active">
										Taches
									</a>
								</li>
							</ul>
							<div class="tab-content" style="max-height:644px;height:644px;" > 
								<div class="tab-pane" id="aboutme">      
									<h5 class="mb-3 mt-4 text-uppercase"><i class="mdi mdi-cards-variant me-1"></i>
										Projets</h5>
									<div class="table-responsive">
										<table class="table text-fade table-borderless table-nowrap mb-0">
											<thead class="table-light">
												<tr>
													<th>#</th>
													<th>Projet</th>
													<th>date debut</th>
													<th>date fin</th>
													<th>etat</th>
												</tr>
											</thead>
											<tbody>
												<?php $counter=1;foreach($projets as $projet){ ?>
													<tr>
														<td><?= $counter ?></td>
														<td><?= $projet->titre ?></td>
														<td><?= $projet->date_debut ?></td>
														<td><?= $projet->date_fin ?></td>
														<td><span class="<?= $projet->etat==1 ? "badge badge-info-light" : "badge badge-warning-light" ?> "><?= $projet->etat==1 ? "terminé" : "en coure" ?></span></td>
													</tr>
												<?php $counter++;} ?>
												<?php foreach($history_projets as $projet){ ?>
													<tr>
														<td><?= $counter ?></td>
														<td><?= $projet->titre ?></td>
														<td><?= $projet->date_debut ?></td>
														<td><?= $projet->date_fin ?></td>
														<td><span class="badge badge-info-light">terminé</span></td>
													</tr>
												<?php $counter++;} ?>	
											</tbody>
										</table>
									</div>

								</div> <!-- end tab-pane -->
								<!-- end about me section content -->

								<div class="tab-pane show active" id="timelinest">
								<h5 class="mb-3 mt-4 text-uppercase"><i class="fa fa-tasks" aria-hidden="true"></i>
										Taches</h5>
									<!-- comment box -->
									<div class="border rounded mt-2 mb-3">
									<div class="table-responsive">
										<table class="table text-fade table-borderless table-nowrap mb-0">
											<thead class="table-light">
												<tr>
													<th>#</th>
													<th>Tache</th>
													<th>Projet</th>
													<th>Duree</th>
													<th>etat</th>
												</tr>
											</thead>
											<tbody>
												<?php $counter=1;foreach($taches as $tache){ ?>
													<tr>
														<td><?= $counter ?></td>
														<td><?= $tache->titre ?></td>
														<td><?= Projet::GET_PROJECT_BY_ID($tache->id_projet)->titre; ?></td>
														<td><?= $tache->duree." joure" ?></td>
														<td><span class="<?= $tache->etat==1 ? "badge badge-info-light" : "badge badge-warning-light" ?>"><?= $tache->etat==1 ? "Terminé" : "En coure" ?></span></td>
													</tr>
												<?php $counter++;} ?>
												<?php foreach($history_taches as $tache){ ?>
													<tr>
														<td><?= $counter ?></td>
														<td><?= $tache->titre ?></td>
														<td><?= Projet::GET_PROJECT_BY_ID($tache->id_projet)->titre; ?></td>
														<td><?= $tache->duree." joure" ?></td>
														<td><span class="badge badge-info-light">Terminé</span></td>
													</tr>
												<?php $counter++;} ?>
											</tbody>
										</table>
									</div>
									</div> <!-- end .border-->
									<!-- end comment box -->

									<!-- Story Box-->

								</div>
								<!-- end timeline content-->
								<!-- end settings content-->

							</div> <!-- end tab-content -->
						</div> <!-- end card body -->
					</div> <!-- end card -->
				</div> <!-- end col -->
			</div>
			<!-- end row-->

		</section>
		<!-- /.content -->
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
	
			
	<div id="chat-box-body">
		<div id="chat-circle" class="waves-effect waves-circle btn btn-circle btn-sm btn-warning l-h-50">
            <div id="chat-overlay"></div>
            <span class="icon-Group-chat fs-18"><span class="path1"></span><span class="path2"></span></span>
		</div>

		<div class="chat-box">
            <div class="chat-box-header p-15 d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <button class="waves-effect waves-circle btn btn-circle btn-primary-light h-40 w-40 rounded-circle l-h-50" type="button" data-bs-toggle="dropdown">
                      <span class="icon-Add-user fs-22"><span class="path1"></span><span class="path2"></span></span>
                  </button>
                  <div class="dropdown-menu min-w-200">
                    <a class="dropdown-item fs-16" href="#">
                        <span class="icon-Color me-15"></span>
                        New Group</a>
                    <a class="dropdown-item fs-16" href="#">
                        <span class="icon-Clipboard me-15"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
                        Contacts</a>
                    <a class="dropdown-item fs-16" href="#">
                        <span class="icon-Group me-15"><span class="path1"></span><span class="path2"></span></span>
                        Groups</a>
                    <a class="dropdown-item fs-16" href="#">
                        <span class="icon-Active-call me-15"><span class="path1"></span><span class="path2"></span></span>
                        Calls</a>
                    <a class="dropdown-item fs-16" href="#">
                        <span class="icon-Settings1 me-15"><span class="path1"></span><span class="path2"></span></span>
                        Settings</a>
                    <div class="dropdown-divider"></div>
					<a class="dropdown-item fs-16" href="#">
                        <span class="icon-Question-circle me-15"><span class="path1"></span><span class="path2"></span></span>
                        Help</a>
					<a class="dropdown-item fs-16" href="#">
                        <span class="icon-Notifications me-15"><span class="path1"></span><span class="path2"></span></span> 
                        Privacy</a>
                  </div>
                </div>
                <div class="text-center flex-grow-1">
                    <div class="text-dark fs-18">Mayra Sibley</div>
                    <div>
                        <span class="badge badge-sm badge-dot badge-primary"></span>
                        <span class="text-muted fs-12">Active</span>
                    </div>
                </div>
                <div class="chat-box-toggle">
                    <button id="chat-box-toggle" class="waves-effect waves-circle btn btn-circle btn-danger-light h-40 w-40 rounded-circle l-h-50" type="button">
                      <span class="icon-Close fs-22"><span class="path1"></span><span class="path2"></span></span>
                    </button>                    
                </div>
            </div>
            <div class="chat-box-body">
                <div class="chat-box-overlay">   
                </div>
                <div class="chat-logs">
                    <div class="chat-msg user">
                        <div class="d-flex align-items-center">
                            <span class="msg-avatar">
                                <img src="../../../images/avatar/2.jpg" class="avatar avatar-lg" alt="">
                            </span>
                            <div class="mx-10">
                                <a href="#" class="text-dark hover-primary fw-bold">Mayra Sibley</a>
                                <p class="text-muted fs-12 mb-0">2 Hours</p>
                            </div>
                        </div>
                        <div class="cm-msg-text">
                            Hi there, I'm Jesse and you?
                        </div>
                    </div>
                    <div class="chat-msg self">
                        <div class="d-flex align-items-center justify-content-end">
                            <div class="mx-10">
                                <a href="#" class="text-dark hover-primary fw-bold">You</a>
                                <p class="text-muted fs-12 mb-0">3 minutes</p>
                            </div>
                            <span class="msg-avatar">
                                <img src="../../../images/avatar/3.jpg" class="avatar avatar-lg" alt="">
                            </span>
                        </div>
                        <div class="cm-msg-text">
                           My name is Anne Clarc.         
                        </div>        
                    </div>
                    <div class="chat-msg user">
                        <div class="d-flex align-items-center">
                            <span class="msg-avatar">
                                <img src="../../../images/avatar/2.jpg" class="avatar avatar-lg" alt="">
                            </span>
                            <div class="mx-10">
                                <a href="#" class="text-dark hover-primary fw-bold">Mayra Sibley</a>
                                <p class="text-muted fs-12 mb-0">40 seconds</p>
                            </div>
                        </div>
                        <div class="cm-msg-text">
                            Nice to meet you Anne.<br>How can i help you?
                        </div>
                    </div>
                </div><!--chat-log -->
            </div>
            <div class="chat-input">      
                <form>
                    <input type="text" id="chat-input" placeholder="Send a message..."/>
                    <button type="submit" class="chat-submit" id="chat-submit">
                        <span class="icon-Send fs-22"></span>
                    </button>
                </form>      
            </div>
		</div>
	</div>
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
		var nav = document.getElementsByClassName('navbar navbar-static-top')[0] ;
		document.getElementById('button_menu').onclick = function () { 
			console.log(nav.getBoundingClientRect().width)
		}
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
					url: "../../../controllers/C_DISPLAY_LAST_notification_employe.php?cin=<?= $_SESSION['cin'] ?>",
					dataType: "json",
					success: function (response) {
						var old_id = localStorage.getItem('id_notification_employe');
						if (old_id == null) {
						localStorage.setItem('id_notification_employe', response[0]);
						showNotification(response[1]);
						} else {
						if (localStorage.getItem('id_notification_employe') < response[0]) {
							localStorage.setItem('id_notification_employe', response[0]);
							showNotification(response[1]);
						}
						}
					}
				});
			})
			
		},4000);
	</script>
</body>
</html>