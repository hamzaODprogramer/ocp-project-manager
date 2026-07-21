<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="../../../images/favicon.ico">
	<script src="../../../node_modules/jquery/dist/jquery.min.js"></script>
    <title>Afficher les projets</title>
	<script src="../../../node_modules/tippy.js/dist/tippy1.js" ></script>
	<script src="../../../node_modules/tippy.js/dist/tippy2.js" ></script>
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<script src="../src/js/vendors.min.js"></script>
	<!-- Style-->  
	<link rel="stylesheet" href="../src/css/style.css?v=<?php echo time(); ?>">
	<link rel="stylesheet" href="../src/css/skin_color.css">
	<script src="../src/js/loader.js"></script>
  </head>
<body class="hold-transition light-skin sidebar-mini theme-primary fixed ltr">
<div id="loader"></div>
<div class="wrapper">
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
	<?php 
		include('menu_admin.php');
		require_once('../../../classes/projet.php');
		require_once('../../../classes/employe.php');
		require_once('../../../classes/tache.php');
		$liste 			= Projet::SHOW();
		$liste_employes = Employe::SHOW();
		$liste_tache	= Tache::SHOW();
		if(isset($_GET['task_add_success'])){
			if($_GET['task_add_success'] == 1){
				echo "<script type='text/javascript'>
					$(function(){
					$('#task_add_success').modal('show');});
					</script>";
			}else{
				echo "<script type='text/javascript'>
					$(function(){
					$('#task_add_error').modal('show');});
				</script>";
			}
		}
		// delete projet modal
		if(isset($_GET['delete_success'])){
			if($_GET['delete_success'] == 1){
				echo "<script type='text/javascript'>
					$(function(){
					$('#delete_success').modal('show');});
					</script>";
			}else{
				echo "<script type='text/javascript'>
					$(function(){
					$('#delete_error').modal('show');});
				</script>";
			}
		}
		// update projet modal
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
		// update tache modal
		if(isset($_GET['update_task_success'])){
			if($_GET['update_task_success'] == 1){
				echo "<script type='text/javascript'>
					$(function(){
					$('#task_update_success').modal('show');});
					</script>";
			}else{
				echo "<script type='text/javascript'>
					$(function(){
					$('#task_update_error').modal('show');});
				</script>";
			}
		}
		// delete tache modal
		if(isset($_GET['delete_task_success'])){
			if($_GET['delete_task_success'] == 1){
				echo "<script type='text/javascript'>
					$(function(){
					$('#task_delete_success').modal('show');});
					</script>";
			}else{
				echo "<script type='text/javascript'>
					$(function(){
					$('#task_delete_error').modal('show');});
				</script>";
			}
		}
		
	?>
	<div class="content-wrapper">
		<div class="container-full" style="margin-top:30px;">
			<!-- Content Header (Page header) -->
			<div class="content-header">
				<div class="d-flex align-items-center">
					<div class="me-auto">
						<h4 class="page-title">Afficher les projets</h4>
						
						<div class="d-inline-block align-items-center">
							<nav>
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
									<li class="breadcrumb-item" aria-current="page">projet</li>
									<li class="breadcrumb-item active" aria-current="page">Afficher les projet</li>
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
							<h4 class="box-title">Liste des projets</h4>	
						</div>
					<div class="box-body">
						<div class="table-responsive">
						<table id="example1" class="text-fade table table-bordered">
							<thead>
								<tr class="text-dark">
									<th  style="max-width: 300px !important;">titre</th>
									<th  style="width: 93px;min-width:93px;">date de début </th>
									<th  style="width: 73px;min-width:73px;">date de fin </th>
									<th  style="width: 90px;">budget </th>
									<th  style="min-width: 140px;max-width: 140px;width: 140px;">action</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach($liste as $projet){ ?>
								<tr>
									<td class="text-dark"><?= $projet->titre ?></td>
									<td><?= $projet->date_debut ?></td>
									<td><?= $projet->date_fin ?></td>
									<td><?= $projet->budget.' DH' ?></td>
									<td class="table-action min-w-100">
										<a id="update_tippy" href="#" style="margin-left: 10px;" class="text-fade hover-primary" data-bs-toggle="modal" data-bs-target="#update<?= $projet->id ?>"><i class="align-middle" data-feather="edit-2"></i></a>
										<a id="delete_tippy" href="<?= "../../../controllers/C_DELETE_projet.php?id=".$projet->id ?>" style="margin-left: 10px;" class="text-fade hover-primary"><i class="align-middle" data-feather="trash"></i></a>
										<a id="display_tippy" href="#" style="margin-left: 10px;" class="text-fade hover-primary" data-bs-toggle="modal" data-bs-target="#info<?= $projet->id ?>"><i class="align-middle" data-feather="eye"></i></a>
										<a id="menu_tippy" href="#" style="margin-left: 10px;" class="text-fade hover-primary" data-bs-toggle="modal" data-bs-target="#other_menu<?= $projet->id ?>"><i class="align-middle" data-feather="list"></i></a>
									</td> 
								</tr>
								<?php } ?>
							</tbody>
						</table>
						<button id="generer_excel" class="btn btn-primary" style="position: absolute;margin-top:-40px;"><i class="fa fa-file-excel-o" aria-hidden="true"></i>&ensp;<h7>Générer un fichier excel</h7></button>
					</div>
				</div>
			</div>
			<?php foreach($liste as $projet){ ?>
			<!-- display info   ---------------------------------------------------------------->
			<div id="info<?= $projet->id ?>"  class="modal fade" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<h4  class="modal-title" id="standard-modalLabel">Informations sur le projet</h4>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
						<div class="card" id="projet_info">
							<div class="card-body">
								<div class="row g-0">
									<div class="col">
										<img onerror="this.src = '../../../images/error/projet.png' " src="../../../images/projet/<?= $projet->image ?>" style="width:100%;border-radius:3%;"  alt="Angelica Ramos">
									</div>
								</div>
								<table class="table my-2">
									<tbody>
										<tr>
											<th>projet</th>
											<td class="text-fade"><?= $projet->titre ?></td>
										</tr>
										<tr>
											<th>date debut</th>
											<td class="text-fade"><?= $projet->date_debut ?></td>
										</tr>
										<tr>
											<th>date de fin</th>
											<td class="text-fade"><?= $projet->date_fin ?></td>
										</tr>
										<tr>
											<th>chef de projet</th>
											<td class="text-fade"><?= Employe::GET_EMPLOYE_BY_CIN($projet->chef)->prenom.' '.Employe::GET_EMPLOYE_BY_CIN($projet->chef)->nom ?></td>
										</tr>
										<tr>
											<th>budget</th>
											<td class="text-fade"><?= $projet->budget.' DH' ?></td>
										</tr>
										<tr>
											<th>avance</th>
											<td>
												<div class="progress">
												<center>
													<div class="row">
														<div class="col"><div class="progress-bar" role="progressbar" style="width: <?= Projet::STATUS_PROJET($projet->id).'%' ?>;" aria-valuemin="0" aria-valuemax="100"></div>
														<div class="col"><?= Projet::STATUS_PROJET($projet->id).'%' ?></div>
													</div>
												</center>
												</div>
											</td>
										</tr>
										<tr >
											<th>description</th>
											<td ><textarea class="form-control pt-10" name="" id="scroll_font"  style="max-height:500px;min-height:100px;overflow-y:scroll;"><?= $projet->description ?></textarea></td>
										</tr>
									</tbody>
								</table>


								<strong class="my-20 d-block">tâches</strong>

								<div class="activity-div">
									<div class="timeline-label">
										<?php foreach($liste_tache as $tache){ ?>
										<?php if($tache->id_projet == $projet->id){ ?>
										<div class="timeline-item">
											<div class="timeline-label fw-500 fs-16"><?= "#".$tache->rang ?>
												<br>
												<small><?= $tache->duree." joure" ?></small>
											</div>
											<div class="timeline-badge">
												<i class="fa fa-genderless text-success fs-14"></i>
											</div>
											<div class="timeline-content d-flex">
												<span class="fw-500 ps-3" style="max-width:320px;"><?= $tache->titre ?></span>
											</div>
										</div>
										<div class="btn-group" style="margin-top:-30px;">
											<button style="margin-left:93px;margin-top:-20px;" class="btn btn-primary" type="button" data-bs-toggle="dropdown"><i class="fa fa-users" style="font-size:18px;"></i> &ensp; afficher les employés</button>
											<div id="task_employe" class="dropdown-menu dropdown-end" style="max-height:200px;overflow-y:scroll;">
												<?php foreach(Employe::EMPLOYE_IN_TASK($tache->id,$projet->id) as $employe){ ?>
													<a class="dropdown-item"><img  id='image_profile' style="width:50px;border-radius:100%;" class="avatar rounded-circle bg-primary-light h-40 w-40" src="../../../images/employe/<?= $employe->image ?>" alt="sdf" /> &nbsp;&nbsp; <?= $employe->prenom.' '.$employe->nom ?></a>
												<?php } ?>
											</div>
										</div>
										<br><br>
										<?php }} ?>
									</div>
								</div>

							</div>
						</div>
						
					</div>						
						
				</div></div></div>
			</div>
			<?php } ?>
			<?php foreach($liste as $projet){ ?>
			<!-- other menu -------------------------------------------------------------------->
			<center>
			<div id="other_menu<?= $projet->id ?>"  class="modal fade" id="menu" tabindex="-1" role="dialog" aria-hidden="true">
				<div  class="modal-dialog modal-dialog-centered">
					<div class="modal-content" style="width: 350px;">
						<div class="modal-header">
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
						</div>
						<div class="modal-body">
							<center>
								<button style="width:300px;" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#menu_employe<?= $projet->id ?>"><i class="fa fa-user-plus" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;&nbsp;ajouter un employé</button><br><br>
								<button style="width:300px;" class="btn btn-primary" data-bs-toggle="modal"  data-bs-target="#add_task<?= $projet->id ?>"><i class="fa fa-tasks" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;&nbsp;ajouter un tache</button>
							</center>
						</div>
					</div>
				</div>
			</div>
			</center>
			<?php } ?>
			<!-- liste employe  ---------------------------------------------------------------->
			<?php foreach($liste as $projet){ ?>
			<div id="menu_employe<?= $projet->id ?>"  class="modal fade"  tabindex="-1" role="dialog" aria-hidden="true">
				<div style="width:1600px;" class="modal-dialog modal-dialog-centered">
					<div  class="modal-content" style="width:1600px;margin-left:-250px;min-height:200px;">
						<div class="modal-header">
							<h4  class="modal-title" id="standard-modalLabel">Ajouter un employé au projet</h4>
							<button onclick="window.location.href = window.location.href.split('?')[0]" type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
						</div>
						<div class="modal-body" style="width:1000px;">
							<center>
							<div class="row">
								<div class="col-12">
									<div class="box">
										<div class="box-body" >
											<div class="table-responsive" id="height-menu-employe">
												<table  id="complex_header" class="text-fade table table-bordered display" style="width:100%">
													<thead>
														<tr class="text-dark">
															<th rowspan="2">nom</th>
														</tr>
														<tr class="text-dark">
															<th style="width:40px;">cin</th>
															<th>poste</th>
															<th>etat</th>
															<th class="w-300" style="max-width:200px !important;">tâche</th>
															<th style="width:168px;max-width:168px;" >action</th>
														</tr>
													</thead>
													<tbody>
														<?php foreach($liste_employes as $employe){ ?>
														<tr>
															<td class="text-dark"><?= $employe->prenom.' '.$employe->nom ?></td>
															<td><?= $employe->cin ?></td>
															<td><?= $employe->poste ?></td>
															<td><span class="badge <?= Employe::EMPLOYE_IN_TRAVAIL($employe->cin) ? 'bg-success-light' : 'bg-warning-light' ?> "><?= Employe::EMPLOYE_IN_TRAVAIL($employe->cin) ? 'Active' : 'Inactive' ?></span></td>
															<th>
																<div class="input-group check_select" id="check_select">
																	<input style="display:none;" value="<?= $employe->cin ?>">
																	<select name="select" onchange="check_existe_employe_in_task('<?= $employe->cin ?>',this.value,this)" id="select_tache<?= $employe->cin ?>" class="form-control select" >
																		<?php foreach(Tache::SHOW() as $tache ){ ?>		
																			<?php if($tache->id_projet == $projet->id){ ?>										
																			<option  value="<?= $tache->id ?>"><?= $tache->titre ?></option>
																		<?php }} ?>
																	</select>
																</div>
															</th>
															<td>
																<button  onclick="add_employe_to_task('<?= $employe->cin ?>',this);etat=this.parentElement.parentElement.children[3].children[0];etat.className = 'badge bg-success-light';etat.innerText='Active' " style="width:100%;" class="btn btn-primary test" ><i class="fa fa-user-plus" aria-hidden="true"></i> &ensp; ajouter</button>
																<button  onclick="remove_employe_from_task('<?= $employe->cin ?>',this,this.parentElement.parentElement.children[3].children[0])" style="width:100%;display:none;" class="btn btn-primary" ><i class="fa fa-user-times" aria-hidden="true"></i> &ensp; supprimer</button>
															</td>
														</tr>
														<?php } ?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
							</center>
						</div>
					</div>
				</div>
			</div>
			<?php } ?>
			<!-- add task ---------------------------------------------------------------------->
			<?php foreach ($liste as $projet){?>
			<div id="add_task<?= $projet->id ?>"  class="modal fade" id="menu_task" tabindex="-1" role="dialog" aria-hidden="true">
				<div  class="modal-dialog modal-dialog-centered">
					<div class="modal-content" style="width: 450px;">
						<div class="modal-header">
							<h4  class="modal-title" id="standard-modalLabel">Formulaire d'ajout une tâche </h4>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
						</div>
						<div class="modal-body">
								<form class="form" method="post" action="../../../controllers/C_ADD_tache.php?id_projet=<?= $projet->id ?>" enctype="multipart/form-data">
									<div class="box-body" style="margin-top:-20px;">
										<div class="form-group">
											<label class="form-label">titre</label>
												<div class="input-group mb-3">
													<span class="input-group-text"><i class="fa fa-text-height" aria-hidden="true"></i></span>
													<input name="titre" type="text" class="form-control">
												</div>
										</div>
										<div class="row">
											<div class="col">
												<div class="form-group">
													<label class="form-label">rang</label>
														<div class="input-group mb-3">
															<span class="input-group-text"><i class="fa fa-list-ol" aria-hidden="true"></i></span>
															<input name="rang" type="number" class="form-control">
														</div>
												</div>
											</div>
											<div class="col">
												<div class="form-group">
													<label class="form-label">durée maximum </label>
														<div class="input-group mb-3">
															<span class="input-group-text"><i class="fa fa-calendar" aria-hidden="true"></i></span>
															<input name="duree" type="number" class="form-control">
															<span class="input-group-text">joure</span>
														</div>
												</div>
											</div>
										</div>
										<div class="form-group">
											<label class="form-label">description</label>
												<div class="input-group mb-3">
													<span class="input-group-text"><i class="fa fa-info" aria-hidden="true"></i></span>
													<textarea name="description" style="height:100px;" id="desc_projet" class="form-control"></textarea>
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
					</div>
				</div>
			</div>
			<?php } ?>
			<!-- display image  ---------------------------------------------------------------->
			<div  class="modal fade" id="hamza" tabindex="-1" role="dialog" aria-hidden="true">
				<div style="width:20%" class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
						</div>
						<div class="modal-body">
							<center>
								<img style="border-radius:10%;width:300px;" onerror="this.src='../../../images/error/contact.png'" src="../../../images/profile.jpeg" alt="">
							</center>
						</div>
					</div>
				</div>
			</div>
			<!-- update  info  ----------------------------------------------------------------->
			<?php foreach($liste as $projet){ ?>
			<div id="update<?= $projet->id ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
				<form action="../../../controllers/C_UPDATE_projet.php?id=<?= $projet->id ?>" method="post" enctype="multipart/form-data">
					<div class="modal-dialog">
						<div class="modal-content" >
							<div class="modal-header">
								<h4 class="modal-title" id="standard-modalLabel">Modifier les informations de projet </h4>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
							</div>
							<div class="modal-body" >
								<div class="overf" style="max-height: 400px;overflow-y: scroll;">
									<div class="mb-3">
										<label  for="username" class="form-label">titre</label>
										<input  class="form-control" value="<?= $projet->titre ?>" type="text" name="titre" required>
									</div>
									<div class="mb-3">
										<label  for="username" class="form-label">chef de projet</label>
										<select id="username" name="chef" class="select2 form-control" >
											<?php foreach($liste_employes as $employe){ ?>
											<option value="<?= $employe->cin ?>" ><?= $employe->cin.' | '.$employe->prenom.' '.$employe->nom ?></option>
											<?php } ?>
										</select>
									</div>
									<div class="mb-3">
										<label  for="username" class="form-label">image</label>
										<input class="form-control" type="file" name="image" accept=".png,.jpg,.jpeg">
									</div>
									<div class="mb-3">
										<label  for="username" class="form-label">date de debut</label>
										<input class="form-control" value="<?= $projet->date_debut ?>" type="date" name="date_debut" required>
									</div>
									<div class="mb-3">
										<label  for="username" class="form-label">date de fin </label>
										<input class="form-control" value="<?= $projet->date_fin ?>" type="date" name="date_fin" required>
									</div>
									<div class="mb-3">
										<label  for="username" class="form-label">budget</label>
										<input class="form-control" value="<?= $projet->budget ?>" type="number" name="budget" required>
									</div>
									<div class="form-group">
										<label class="form-label" >description</label>
										<textarea style="max-height:90px;" rows="5" class="form-control" required  name="description"><?= $projet->description ?></textarea>
									</div>
									<strong class="my-20 d-block">tâches</strong>
									<?php foreach($liste_tache as $tache){ ?>
										<?php if($tache->id_projet == $projet->id ){ ?>
											<span class="form-control">
												<button onclick="$('<?= '#update'.$projet->id ?>').hide()" data-bs-dismiss="modal" type="button" class="btn btn-primary" style="width:10%;" data-bs-toggle="modal"  data-bs-target="#update_task<?= $tache->id ?>"><i class="fa fa-pencil" aria-hidden="true"></i></button>
												<button type="button" class="btn btn-danger" style="width:10%;" data-bs-toggle="modal"  data-bs-target="#task_u"><a style="color:white;" href="../../../Controllers/C_DELETE_tache.php?id=<?= $tache->id ?>"><i class="fa fa-trash" aria-hidden="true"></i></a></button>
												&ensp; <?= $tache->titre ?>
											</span><br>
										<?php } ?>
									<?php } ?>
								</div>
							</div>
							<div class="modal-footer">
								<button type="submit"  class="btn btn-primary" >enregistrer</button>
								<button type="button"  class="btn btn-primary-light" data-bs-dismiss="modal">fermer</button>
							</div>
						</div><!-- /.modal-content -->
					</div><!-- /.modal-dialog -->
				</div>
			</form>
			</div>
			<?php } ?>
			<?php foreach($liste_tache as $tache){ ?>
			<!--  update tasks  ---------------------------------------------------------------------------->
			<div id="update_task<?= $tache->id ?>"  class="modal fade"  tabindex="-1" role="dialog" aria-hidden="true">
				<div style="width:50%;" class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header">
						<h4 class="modal-title" id="standard-modalLabel">Modifier les informations de tache</h4>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
						</div>
						<div class="modal-body">
						<form class="form" method="post" action="../../../controllers/C_UPDATE_tache.php?id=<?= $tache->id ?>" enctype="multipart/form-data">
									<div class="box-body" style="margin-top:-20px;">
										<div class="form-group">
											<label class="form-label">titre</label>
												<div class="input-group mb-3">
													<input name="titre" value="<?= $tache->titre ?>" type="text" class="form-control">
												</div>
										</div>
										<div class="row">
											<div class="col">
												<div class="form-group">
													<label class="form-label">rang</label>
														<div class="input-group mb-3">
															<input name="rang" value="<?= $tache->rang ?>" type="number" class="form-control">
														</div>
												</div>
											</div>
											<div class="col">
												<div class="form-group">
													<label class="form-label">durée maximum </label>
														<div class="input-group mb-3">
															<input name="duree" value="<?= $tache->duree ?>" type="number" class="form-control">
															<span class="input-group-text">joure</span>
														</div>
												</div>
											</div>
										</div>
										<div class="form-group">
											<label class="form-label">description</label>
												<div class="input-group mb-3">
													<textarea name="description" style="height:100px;" id="desc_projet" class="form-control"><?= $tache->description ?></textarea>
												</div>
										</div>
									</div>
									<!-- /.box-< -->
									<div class="box-footer">
										<button type="submit" class="btn btn-primary">
										<i class="ti-save-alt"></i>&nbsp;&nbsp;<span>sauvegarder </span>
										</button>
									</div>  
								</form>
						</div>
					</div>
				</div>
			</div>
			<?php } ?>
		<!-- END ------------------------------------------------------------------------>
		</div></div></div></div></section>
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

		<div id="task_add_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-success">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-check fs-36"></i>
							<h4 class="mt-2">La tache a été ajouté</h4>
							<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<div id="task_add_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-danger">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-times-circle-o fs-36"></i>
							<h4 class="mt-2">La tache n'a pas été ajouté. Il y a une erreur<h4>
							<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<div id="employe_task_add_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-success">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-check fs-36"></i>
							<h4 class="mt-2">L'employé a été ajouté à la tâche</h4>
							<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<div id="employe_task_add_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-danger">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-times-circle-o fs-36"></i>
							<h4 class="mt-2">L'employé n'a pas été ajouté à la tâche. Il y a une erreur ou il peut déjà exister<h4>
							<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<!--########################################  add employe to task  ###################################################-->
		<div id="employe_task_delete_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-success">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-check fs-36"></i>
							<h4 class="mt-2">L'employé a été retiré de la tâche</h4>
							<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<div id="employe_task_delete_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-danger">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-times-circle-o fs-36"></i>
							<h4 class="mt-2">L'employé n'a pas été retiré à la tâche. Il y a une erreur<h4>
							<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<!--########################################  delete projet ###################################################-->
		<div id="delete_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-success">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-check fs-36"></i>
							<h4 class="mt-2">Le projet a été supprimé</h4>
							<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<div id="delete_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-danger">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-times-circle-o fs-36"></i>
							<h4 class="mt-2">Le projet n'a pas été supprimé. Il y a une erreur<h4>
							<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<!--########################################  update projet ###################################################-->
		<div id="update_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-success">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-check fs-36"></i>
							<h4 class="mt-2">Les informations de projet a été modifier avec succès</h4>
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
							<h4 class="mt-2">les information de projet n'a pas été modifier. Il y a une erreur<h4>
							<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<!--########################################  update tache ###################################################-->
		<div id="task_update_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-success">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-check fs-36"></i>
							<h4 class="mt-2">Les informations de tâche a été modifier avec succès</h4>
							<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<div id="task_update_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-danger">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-times-circle-o fs-36"></i>
							<h4 class="mt-2">les information de tâche n'a pas été modifier. Il y a une erreur<h4>
							<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<!--########################################  delete tache ###################################################-->
		<div id="task_delete_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-success">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-check fs-36"></i>
							<h4 class="mt-2">La tâche a été supprimé</h4>
							<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		<div id="task_delete_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-sm">
				<div class="modal-content modal-filled bg-danger">
					<div class="modal-body p-4">
						<div class="text-center text-white">
							<i class="fa fa-times-circle-o fs-36"></i>
							<h4 class="mt-2">La tâche n'a pas été supprimé. Il y a une erreur<h4>
							<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
						</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		
		<script src="../../../node_modules/to_excel.js"></script>
		<script src="../src/js/vendors.min.js"></script>
		<script src="../src/js/pages/chat-popup.js"></script>
		<script src="../src/js/vendors.min.js"></script>
		<script src="../../../assets/vendor_components/bootstrap-select/dist/js/bootstrap-select.js"></script>
		<script src="../../../assets/vendor_components/select2/dist/js/select2.full.js"></script>
		<script src="../../../assets/icons/feather-icons/feather.min.js"></script>
		<script src="../../../assets/vendor_components/datatable/datatables.min.js"></script>
		<script src="../../../assets/vendor_components/tiny-editable/mindmup-editabletable.js"></script>
		<script src="../../../assets/vendor_components/tiny-editable/numeric-input-example.js"></script>
		<script src="../src/js/pages/data-table.jss"></script>
		<!-- edulearn App -->
		<script src="../src/js/demo.js"></script>
		<script src="../src/js/template.js"></script>
		<script src="../../../node_modules/to_excel.js"></script>
		<script src="../src/js/pages/test.js"></script>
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
			function add_employe_to_task(cin_employe,btn){
				var id_tache = btn.parentElement.parentElement.children[4].children[0].children[1].value;
				var ajax = new XMLHttpRequest();
				ajax.open('GET','../../../controllers/C_ADD_employe_en_tache.php?cin_employe='+cin_employe+'&id_tache='+id_tache,true);
				ajax.send();
				ajax.onreadystatechange = function (){
					if (this.readyState === 4 && this.status === 200){
						if(this.responseText==1){
							$('#employe_task_add_success').modal('show');
							btn.style.display = "none";
							btn.parentElement.children[1].style.display = "unset";
						} 
					}
				}
			}
			function remove_employe_from_task(cin_employe,btn,badge){
				var id_tache = btn.parentElement.parentElement.children[4].children[0].children[1].value;
				var ajax = new XMLHttpRequest();
				ajax.open('GET','../../../controllers/C_DELETE_employe_en_tache.php?cin_employe='+cin_employe+'&id_tache='+id_tache,true);
				ajax.send();
				ajax.onreadystatechange = function (){
					if (this.readyState === 4 && this.status === 200){
						if(this.responseText==1){
							$('#employe_task_delete_success').modal('show');
							btn.style.display = "none";
							btn.parentElement.children[0].style.display = "unset";
						} 
						else $('#employe_task_delete_error').modal('show');
					}
				}
				$.ajax({
					type: "GET",
					url: "../../../controllers/C_CHECK_etat_employe.php?cin="+cin_employe,
					dataType: "text",
					success: function (response) {
						if(!response){
							badge.className = "badge bg-warning-light";
							badge.innerText = "Inactive";
						}
					}
				});
			}
			function check_existe_employe_in_task(cin_employe,id_tache,select){
				var ajax = new XMLHttpRequest();
				ajax.open('GET','../../../controllers/C_CHECK_employe_en_tache.php?cin_employe='+cin_employe+'&id_tache='+id_tache,true);
				ajax.send();
				ajax.onreadystatechange = function (){
					if (this.readyState === 4 && this.status === 200){
						if(this.responseText=="yes"){
							select.parentElement.parentElement.parentElement.children[5].children[0].style.display="none";
							select.parentElement.parentElement.parentElement.children[5].children[1].style.display="unset";
						} 
						else{
							select.parentElement.parentElement.parentElement.children[5].children[0].style.display="unset";
							select.parentElement.parentElement.parentElement.children[5].children[1].style.display="none";
						}
					}
				}
			}
			function sleep(ms) {
					return new Promise(resolve => setTimeout(resolve, ms));
			}
			window.onload = async function(){
				let select = document.getElementsByClassName('input-group check_select');
				for(let i=0;i<select.length;i++){
					let ajax = new XMLHttpRequest();
					ajax.open('GET','../../../controllers/C_CHECK_employe_en_tache.php?cin_employe='+select[i].children[0].value+'&id_tache='+select[i].children[1].value,true);
					await sleep(100);
					ajax.send();
					ajax.onreadystatechange = function(){
						if (this.readyState === 4 && this.status === 200){
							if(this.responseText=="non"){
								select[i].parentElement.parentElement.children[5].children[0].style.display = "";
								select[i].parentElement.parentElement.children[5].children[1].style.display = "none";
							} 
							else if(this.responseText=="yes"){
								select[i].parentElement.parentElement.children[5].children[0].style.display = "none";
								select[i].parentElement.parentElement.children[5].children[1].style.display = "";
							}
						}
					}
				}
			}

			$('#generer_excel').click(function(){
				var table = document.getElementById("example1");
				var workbook = XLSX.utils.book_new();
				var worksheet = XLSX.utils.table_to_sheet(table);
				XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");
				XLSX.writeFile(workbook, "Liste_des_projets.xlsx");
			})

			tippy('#update_tippy', {
				content: "<i>Modifier les informations de  projet</i>",
				allowHTML:true,
				placement:'bottom',
				duration:'3',// =>3s
				delay:'1', // le temp nessessaire pour aparaitre de message
			});
			tippy('#delete_tippy', {
				content: "<i>Supprimer le projet</i>",
				allowHTML:true,
				placement:'bottom',
				duration:'3',// =>3s
				delay:'1', // le temp nessessaire pour aparaitre de message
			});
			tippy('#display_tippy', {
				content: "<i>Afficher les informations de pojet</i>",
				allowHTML:true,
				placement:'bottom',
				duration:'3',// =>3s
				delay:'1', // le temp nessessaire pour aparaitre de message
			});
			tippy('#menu_tippy', {
				content: "<i>autre options</i>",
				allowHTML:true,
				placement:'bottom',
				duration:'3',// =>3s
				delay:'1', // le temp nessessaire pour aparaitre de message
			});
		</script>
		<script src="../../../node_modules/to_excel.js"></script>
</div>
</div>
</body>
</html>