<?php
	session_start();
	require_once('../../../classes/employe.php');
	require_once('../../../classes/tache.php');
	$liste_projets = Employe::SHOW_PROJECT_CHEF($_SESSION['cin']);
	$liste_taches  = Tache::SHOW();
	$employe 	   = Employe::GET_EMPLOYE_BY_CIN($_SESSION['cin']);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
	<script src="../src/js/loader.js"></script>
    <link rel="icon" href="../../../images/favicon.ico">
	<script src="../src/js/vendors.min.js"></script>
    <title>mes projets</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<link rel="stylesheet" href="../src/css/vendors_css.css">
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

		.ck-editor__editable[role="textbox"] {
			/* editing area */
			min-height: 350px;
			max-height: 350px;
		}
		
		.ck-content .image {
			/* block images */
			max-width: 50%;
			margin: 20px auto;
		}
	</style>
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
				<a onclick="window.location.href = 'profile.php' " class="waves-effect waves-light dropdown-toggle w-auto l-h-12 bg-transparent p-0 no-shadow" title="User" data-bs-toggle="dropdown" data-bs-target="#liste_profile">
					<div class="d-flex pt-1 align-items-center">
						<img onerror="this.src = '../../../images/error/employe.png' " src="../../../images/employe/<?= $employe->image ?>" class="avatar rounded-circle bg-primary-light h-40 w-40" alt="" />
					</div>
				</a>
			</li>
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
  	include('menu_employe.php');
	  if(isset($_GET['update_success'])){
		if($_GET['update_success'] == 1){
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
	//-----------------  valider projet
	if(isset($_GET['add_success'])){
		if($_GET['add_success'] == 1){
			echo "<script type='text/javascript'>
				$(function(){
				$('#valide_success').modal('show');});
				</script>";
		}else{
			echo "<script type='text/javascript'>
				$(function(){
				$('#valide_error').modal('show');});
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
					<h4 class="page-title">Chef</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">projet</li>
								<li class="breadcrumb-item active" aria-current="page">En tant que chef</li>
							</ol>
						</nav>
					</div>
				</div></div></div>
				<section class="content">
					<div class="row">
						<div class="col-12">
						<div class="box">
							<div class="box-header">
								<h4 class="box-title">Liste des projets</h4>	
							</div>
						<div class="box-body">
							<div class="table-responsive">
							<table id="example1" class="text-fade table table-bordered">
								<thead>
									<tr class="text-dark">
										<th  style="width: 10px;">id</th>
										<th  style="max-width: 300px !important;">projet</th>
										<th  style="width: 93px;min-width:93px;">date de début </th>
										<th  style="width: 73px;min-width:73px;">date de fin </th>
										<th  style="width:50px;">etat</th>
										<th  style="min-width: 140px;max-width: 140px;width: 140px;">action</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach($liste_projets as $projet){ ?>
										<tr>
											<td class="text-dark"><?= $projet->id ?></td>
											<td><?= $projet->titre ?></td>
											<td><?= $projet->date_debut ?></td>
											<td><?= $projet->date_fin ?></td>
											<td><span class="<?= $projet->etat==1 ? "badge bg-warning-light h2" : "badge bg-success-light h2" ?>" ><?= $projet->etat==1 ? "Terminé" : "En coure" ?></span></td>
											<td class="table-action min-w-100">
												<button style="<?= Projet::SHOW_REPORT($projet->id)!="" ? "display:none;" : null ?>" class="btn btn-primary pt-2 pb-2 pl-5 pr-5" data-bs-toggle="modal" data-bs-target="#rapport<?= $projet->id ?>"><i class="align-middle" data-feather="check-circle"></i>&ensp;valider</button>
												<button style="padding: 6.5px;<?= Projet::SHOW_REPORT($projet->id)=="" ? "display:none;" : null ?>" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#rapport<?= $projet->id ?>">&ensp;<i data-feather="eye"></i> afficher&ensp;</button>
												<button class="btn btn-primary" style="padding: 6.5px;" data-bs-toggle="modal" data-bs-target="#liste_task<?= $projet->id ?>"><i data-feather="grid" ></i></button>
											</td> 
										</tr>
									<?php } ?>
								</tbody>
							</table></div>
					</div>
				</div>
			</div>
		  </section>
		<?php foreach($liste_projets as $projet){ ?>
			<!-- liste tasks   ------------------------------------------------------------------>							
			<div id="liste_task<?= $projet->id ?>" class="modal fade"  tabindex="-1" role="dialog" aria-hidden="true">
				<div  class="modal-dialog modal-dialog-centered" style="width:1000px;">
					<div class="modal-content" style="width:1000pxx;margin-left:-150pxx;">
						<div class="modal-header">
							<h4  class="modal-title" id="standard-modalLabel">Listes des tâches</h4>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
						</div>
						<div id="task_employe" class="modal-body" style="width:800p;max-height:430px;overflow-y:scroll;">
							<center>
								<div class="list-group">
									<?php foreach($liste_taches as $tache){ ?>
										<?php if($tache->id_projet == $projet->id){ ?>
											<h4 class="text-start"><a href="#" class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#menu<?= $tache->id ?>" onclick="$('#liste_task<?= $projet->id ?>').modal('hide')"><i class="<?= $tache->etat == 1 ? "fa fa-check-circle-o" : "fa fa-circle-o" ?>" aria-hidden="true"></i>&ensp;<?= $tache->titre ?><span class="" style="float:right;"><strong><?= $projet->rang ?></strong></span></a></h4>
										<?php } ?>		
									<?php } ?>
								</div>
							</center>
						</div>
					</div>
				</div>
			</div>
			<?php foreach($liste_taches as $tache){ ?>
				<?php if($tache->id_projet == $projet->id){ ?>
				<!-- option task   ------------------------------------------------------------------>
					<div id="option_task<?= $tache->id ?>" class="modal fade"  tabindex="-1" role="dialog" aria-hidden="true">							
						<div   class="modal-dialog modal-dialog-centered">
							<div class="modal-content" style="width:1000pxx;margin-left:-150pxx;">
								<div class="modal-header">
									<h4  class="modal-title" id="standard-modalLabel">Listes des employés</h4>
									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
								</div>
								<div id="task_employe" class="modal-body">
									<button class="btn btn-primary"><i class="fa fa-file-text" aria-hidden="true"></i>afficher les rapports</button>
									<button class="btn btn-primary"><i class="fa fa-check-circle-o" aria-hidden="true"></i>valider la tache</button>
								</div>
							</div>
						</div>
					</div>
				<?php } ?>
			<?php } ?>
			<?php foreach($liste_taches as $tache){ ?>
				<?php if($tache->id_projet == $projet->id){ ?>
					<!-- other menu -------------------------------------------------------------------->
					<center>
					<div  class="modal fade" id="menu<?= $tache->id ?>" tabindex="-1" role="dialog" aria-hidden="true">
						<div  class="modal-dialog modal-dialog-centered">
							<div class="modal-content" style="width: 350px;">
								<div class="modal-header">
									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
								</div>
								<div class="modal-body">
									<center>
										<button onclick = "validate_task('<?= $tache->id ?>','<?= $projet->id ?>');" style="width:300px;<?= $tache->etat==1 ? "display:none;" : null ?>" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#menu_employe"><i class="fa fa-check-circle" aria-hidden="true" style="font-size:19px;"></i>&nbsp;&nbsp;&nbsp;&nbsp;valider la tache</button><br><br>
										<button style="width:300px;" class="btn btn-primary" data-bs-toggle="modal"  data-bs-target="#liste_employes<?= $tache->id ?>"><i class="fa fa-file-text-o" aria-hidden="true" style="font-size:19px;"></i>&nbsp;&nbsp;&nbsp;&nbsp;afficher le rapport</button>
									</center>
								</div>
							</div>
						</div>
					</div>
					</center>
				<?php } ?>
			<?php } ?>
			<?php foreach($liste_taches as $tache){ ?>
				<?php if($tache->id_projet == $projet->id){ ?>
					<!-- liste des employes ------------------------------------------------------------>
					<div id="liste_employes<?= $tache->id ?>" class="modal fade"  tabindex="-1" role="dialog" aria-hidden="true">
						<div  class="modal-dialog modal-dialog-centered" style="width:1000px;">
							<div class="modal-content" style="width:1000pxx;margin-left:-150pxx;">
								<div class="modal-header">
									<h4  class="modal-title" id="standard-modalLabel">Listes des employés</h4>
									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
								</div>
								<div id="task_employe" class="modal-body" style="width:800p;max-height:430px;overflow-y:scroll;">
									<center>
										<div class="list-group">
											<?php foreach(Employe::EMPLOYE_IN_TASK($tache->id,$projet->id) as $employe){ ?>
												<h4 class="d-flex"><a href="#" class="list-group-item list-group-item-action d-flex" data-bs-toggle="modal" data-bs-target="#rapport_employe<?= $employe->cin.$tache->id ?>"><div class="d-flex pt-1 align-items-center"><img src="../../../images/employe/<?= $employe->image ?>" class="avatar rounded-circle bg-primary-light h-40 w-40 mb-1" alt="" />&ensp;<?= $employe->prenom.' '.$employe->nom ?></div></a></h4>
											<?php } ?>
										</div>
									</center>
								</div>
							</div>
						</div>
					</div>
					<?php foreach(Employe::EMPLOYE_IN_TASK($tache->id,$projet->id) as $employe){ ?>
						<!-- employe rapport --------------------------------------------------------------->
						<div id="rapport_employe<?= $employe->cin.$tache->id ?>" class="modal fade" id="rapport_employe" tabindex="-1" role="dialog" aria-hidden="true">
							<div  class="modal-dialog modal-dialog-centered" style="width:1000px;">
								<div class="modal-content" style="width:1000px;margin-left:-150px;">
									<div class="modal-header">
										<h4  class="modal-title" id="standard-modalLabel">Rapport de validation de projet</h4>
										<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
									</div>
									<div class="modal-body" style="width:800px;height:430px;">
									<div id="container">
										<textarea name="" id="editor<?= $employe->cin.$tache->id.$projet->id ?>" cols="30" rows="10"><?= Tache::SHOW_REPORT($employe->cin,$tache->id); ?><?= Projet::SHOW_REPORT($projet->id)=="" ? '.' : null ?></textarea>
									</div>
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
				<?php } ?>
			<?php } ?>
			<!-- rapport projet -------------------------------------------------------------------->
			<div id="rapport<?= $projet->id ?>" class="modal fade"  tabindex="-1" role="dialog" aria-hidden="true">
				<form action="<?= Projet::SHOW_REPORT($projet->id)=="" ? "../../../controllers/C_ADD_rapport_projet.php?id=".$projet->id."&cin=".$_SESSION['cin'] : "../../../controllers/C_UPDATE_rapport_projet.php?id=".$projet->id."&cin=".$_SESSION['cin'] ?>"  method="post">
					<div  class="modal-dialog modal-dialog-centered" style="width:1000px;">
						<div class="modal-content" style="width:1000px;margin-left:-150px;">
							<div class="modal-header">
								<h4  class="modal-title" id="standard-modalLabel">Rapport de validation de projet</h4>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
							</div>
							<div class="modal-body" style="width:800px;height:430px;">
							<div id="container">
								<textarea name="rapport" id="editor_rapport<?= $projet->id ?>" cols="30" rows="10"><?= Projet::SHOW_REPORT($projet->id) ?><?= Projet::SHOW_REPORT($projet->id)=="" ? '.' : null ?></textarea>
							</div>
							</div>
							<div class="box-footer">
								<button type="submit" class="btn btn-primary">
									<i class="ti-save-alt"></i>&nbsp;&nbsp;<span> <?= Projet::SHOW_REPORT($projet->id)=="" ? "valider et sauvegarder" : "sauvegarder" ?></span>
								</button>
							</div> 
						</div>
					</div>
				</form>
			</div>
		<?php } ?>  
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
	
</div>
	<!-- *************************   valide tache   ********************************************** -->
	<div id="task_valide_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">La validation a été effectuée avec succès</h4>
						<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<div id="task_valide_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-danger">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-times-circle-o fs-36"></i>
						<h4 class="mt-2">La validation n'a pas été effectuée avec succès. Il y a une erreur<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<!-- *************************   valide projet   ********************************************** -->
	<div id="valide_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">La validation a été effectuée avec succès</h4>
						<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<div id="valide_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-danger">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-times-circle-o fs-36"></i>
						<h4 class="mt-2">La validation n'a pas été effectuée avec succès<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<!-- *************************   modifier rappoer projet   ********************************************** -->
	<div id="update_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">Le rapport a été modifié</h4>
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
						<h4 class="mt-2">Le rapport n'a pas été modifié. Il y a une erreur<h4>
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
	<script src="../../../assets/vendor_components/bootstrap-select/dist/js/bootstrap-select.js"></script>
	<script src="../src/js/pages/test.js"></script>
	<script src="../src/js/pages/ckeditor.js"></script>
	<script>
		<?php foreach($liste_projets as $projet){ ?>
			<?php foreach($liste_taches as $tache){ ?>
				<?php foreach(Employe::EMPLOYE_IN_TASK($tache->id,$projet->id) as $employe){ ?>
					ClassicEditor
					.create( document.querySelector( '#editor<?= $employe->cin.$tache->id.$projet->id ?>' ) )
					.catch( error => {
					console.error( error );
					} );
				<?php } ?>
			<?php } ?>
		<?php } ?>
		<?php foreach($liste_projets as $projet){ ?>
			ClassicEditor
			.create( document.querySelector( '#editor_rapport<?= $projet->id ?>' ) )
			.catch( error => {
				console.error( error );
			} );
		<?php } ?> 
		var nav = document.getElementsByClassName('navbar navbar-static-top')[0] ;
		document.getElementById('button_menu').onclick = function () { 
			console.log(nav.getBoundingClientRect().width)
		}
		function validate_task(id_tache,id_projet){
			var ajax = new XMLHttpRequest();
			ajax.open('GET','../../../controllers/C_VALIDATE_tache.php?id_tache='+id_tache+'&id_projet='+id_projet);
			ajax.send();
			ajax.onreadystatechange = function(){
				if (this.readyState === 4 && this.status === 200){
					if(this.responseText=="yes"){
						$('#task_valide_success').modal('show');
						setTimeout(function() {
							var url = window.location.href;
							window.location.href = url.replace(url.substring(url.indexOf('?')),'')
						}, 2000);

					} 
					else{
						$('#task_valide_error').show();
					}
				}
			}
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