<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="../../../images/favicon.ico">
	<script src="../../../node_modules/tippy.js/dist/tippy1.js" ></script>
	<script src="../../../node_modules/tippy.js/dist/tippy2.js" ></script>
    <title>Afficher les employés</title>
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	<script src="../src/js/vendors.min.js"></script>
	<script src="../../../node_modules/to_excel.js"></script>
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
		<a href="index_admin.html" class="logo" style="height: 90px;">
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
  <?php include('menu_admin.php');
		require_once('../../../classes/employe.php');
		$liste  = Employe::SHOW();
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
		if(isset($_GET['delete_success'])){
			if($_GET['delete_success'] == 1){
				echo "<script type='text/javascript'>
					$(function(){
					$('#delete_success').modal('show');});
					</script>";
			}else if($_GET['delete_success'] == 2){
				echo "<script type='text/javascript'>
					$(function(){
					$('#delete_chef_error').modal('show');});
				</script>";
			}else{
				echo "<script type='text/javascript'>
					$(function(){
					$('#delete_error').modal('show');});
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
					<h4 class="page-title">Afficher les employés</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">employé</li>
								<li class="breadcrumb-item active" aria-current="page">Afficher les employés</li>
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
								<th  style="width: 104px;min-width:104px;">date naissance</th>
								<th  style="width: 200px;">poste</th>
								<th  style="min-width: 100px;max-width: 100px;width: 100px;">action</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach($liste as $employe){ ?>
							<tr>
								<td class="text-dark">
								<img onerror="this.src = '../../../images/error/employe.png' " class="avatar rounded-circle bg-primary-light h-40 w-40" id='image_profile' style="width:40px;border-radius:100%;" src="../../../images/employe/<?= $employe->image ?>" alt="sdf" /> &nbsp;&nbsp; <?= $employe->prenom.' '.$employe->nom ?>
								</td>
								<td><?= $employe->cin ?></td>
								<td><?= $employe->date ?></td>
								<td><?= $employe->poste ?></td>
								<td class="table-action min-w-100">
									<a id="update_tippy" href="#" style="margin-left: 10px;" class="text-fade hover-primary" data-bs-toggle="modal" data-bs-target="#update<?= $employe->cin ?>"><i class="align-middle" data-feather="edit-2"></i></a>
									<a id="delete_tippy" href="../../../controllers/C_DELETE_employe.php?cin=<?= $employe->cin ?>" style="margin-left: 10px;" class="text-fade hover-primary"><i class="align-middle" data-feather="trash"></i></a>
									<a id="display_tippy" href="#" style="margin-left: 10px;" class="text-fade hover-primary" data-bs-toggle="modal" data-bs-target="#info<?= $employe->cin ?>"><i class="align-middle" data-feather="eye"></i></a>
								</td> 
							</tr>
							
							<!-- display info   ---------------------------------------------------------------->
							<div id="info<?= $employe->cin ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h4  class="modal-title" id="standard-modalLabel">Informations sur l'employé</h4>
											<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										</div>
										<div class="modal-body">
											<center>
											<div class="card text-center" >
												<div class="card-body" >
													<img onerror="this.src = '../../../images/error/employe.png' " src="../../../images/employe/<?= $employe->image ?>" class="bg-light w-100 h-100 rounded-circle avatar-lg img-thumbnail" alt="profile-image">

													<h4 class="mb-0 mt-2"><?= $employe->prenom.' '.$employe->nom ?></h4>
													<p class="text-muted fs-14"><?= $employe->poste ?></p>
													<div class="mt-20" id="scroll_font" style="max-height:250px;overflow-y:scroll;">
													<div class="card">
														<div class="card-body">
															<div class="row">
															<div class="col-sm-3">
																<p class="mb-0">CIN</p>
															</div>
															<div class="col-sm-9">
																<p class="text-muted mb-0"><?= $employe->cin ?></p>
															</div>
															</div>
															<hr>
															<div class="row">
															<div class="col-sm-3">
																<p class="mb-0">Nom</p>
															</div>
															<div class="col-sm-9">
																<p class="text-muted mb-0"><?= $employe->nom ?></p>
															</div>
															</div>
															<hr>
															<div class="row">
															<div class="col-sm-3">
																<p class="mb-0">Prénom</p>
															</div>
															<div class="col-sm-9">
																<p class="text-muted mb-0"><?= $employe->prenom ?></p>
															</div>
															</div>
															<hr>
															<div class="row">
															<div class="col-sm-3">
																<p class="mb-0">Sex</p>
															</div>
															<div class="col-sm-9">
																<p class="text-muted mb-0"><?= $employe->sex ?></p>
															</div>
															</div>
															<hr>
															<div class="row">
															<div class="col-sm-3">
																<p class="mb-0">Né</p>
															</div>
															<div class="col-sm-9">
																<p class="text-muted mb-0"><?= $employe->date.' / '.$employe->lieu ?></p>
															</div>
															</div>
															<hr>
															<div class="row">
															<div class="col-sm-3">
																<p class="mb-0">Télèphone</p>
															</div>
															<div class="col-sm-9">
																<p class="text-muted mb-0"><?= $employe->telephone ?></p>
															</div>
															</div>
															<hr>
															<div class="row">
															<div class="col-sm-3">
																<p class="mb-0">Email</p>
															</div>
															<div class="col-sm-9">
																<p class="text-muted mb-0"><?= $employe->email ?></p>
															</div>
															</div>
															<hr>
															<div class="row">
															<div class="col-sm-3">
																<p class="mb-0">Adresse</p>
															</div>
															<div class="col-sm-9">
																<p class="text-muted mb-0"><?= $employe->adresse ?></p>
															</div>
															</div>
														</div>
														</div>
													</div>
												</div> <!-- end card-body -->
											</div>
											</center>						
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-primary-light" data-bs-dismiss="modal">fermer</button>
										</div>
									</div>
								</div>
							</div>
							<!-- UPDATE INFO -------------------------------------------------------- -->
							<div id="update<?= $employe->cin ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
								<form action="../../../controllers/C_UPDATE_employe.php" method="post" enctype="multipart/form-data">
									<div class="modal-dialog">
										<div class="modal-content" >
											<div class="modal-header">
												<h4 class="modal-title" id="standard-modalLabel">Modifier les informations sur les employés</h4>
												<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
											</div>
											<div class="modal-body" >
												<div class="overf" style="max-height: 400px;overflow-y: scroll;">
													<div class="mb-3">
														<label  for="username" class="form-label">cin</label>
														<input  class="form-control" value="<?= $employe->cin ?>" type="text" name="cin" readonly>
													</div>
													<div class="mb-3">
														<label  for="username" class="form-label">image</label>
														<input  class="form-control"  type="file" name="image" accept=".png,.jpg,.jpeg">
													</div>
													<div class="mb-3">
														<label  for="username" class="form-label">nom</label>
														<input  class="form-control" value="<?= $employe->nom ?>" type="text" name="nom" required>
													</div>
													<div class="mb-3">
														<label  for="username" class="form-label">prenom</label>
														<input class="form-control" value="<?= $employe->prenom ?>" type="text" name="prenom" required>
													</div>
													<div class="mb-3">
														<label  for="username" class="form-label">sex</label>
														<select name="sex" id="" class="form-control">
															<option value="homme" <?= $employe->sex =="homme" ? 'selected' : null ?>>homme</option>
															<option value="femme" <?= $employe->sex =="femme" ? 'selected' : null ?> >femme</option>
														</select>
													</div>
													<div class="mb-3">
														<label  for="username" class="form-label">date de naissance</label>
														<input class="form-control" value="<?= $employe->date ?>" type="date" name="date" required>
													</div>
													<div class="mb-3">
														<label  for="username" class="form-label">lieu de naissance</label>
														<input class="form-control" value="<?= $employe->lieu ?>" type="text" name="lieu" required>
													</div>
													<div class="mb-3">
														<label  for="username" class="form-label">poste</label>
														<input class="form-control" value="<?= $employe->poste ?>" type="text" name="poste" required>
													</div>
													<div class="mb-3">
														<label  for="username" class="form-label">télèphone</label>
														<input class="form-control" value="<?= $employe->telephone ?>" type="text" name="telephone" required>
													</div>
													<div class="mb-3">
														<label  for="username" class="form-label">email</label>
														<input class="form-control" value="<?= $employe->email ?>" type="email" name="email" required>
													</div>
													<div class="form-group">
														<label class="form-label" >adresse</label>
														<textarea style="max-height:60px;" rows="5" class="form-control" required  name="adresse"><?= $employe->adresse ?></textarea>
													</div>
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
						</tbody>
					</table>
					<button id="generer_excel" class="btn btn-primary" style="position: absolute;margin-top:-40px;"><i class="fa fa-file-excel-o" aria-hidden="true"></i>&ensp;<h7>Générer un fichier excel</h7></button>
				</div>
			</div>
		</div>
  </div></div></div></div></section>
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
  <div id="update_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">Les informations de l'employé a été modifier avec succès</h4>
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
						<h4 class="mt-2">les information de L'employé n'a pas été modifier. Il y a une erreur<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<!-- modal delete  -------------------------------------------------------------->
	<div id="delete_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">L'employé a été supprimé</h4>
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
						<h4 class="mt-2">L'employé n'a pas été supprimé. Il y a une erreur<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	<div id="delete_chef_error" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-danger">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-times-circle-o fs-36"></i>
						<h4 class="mt-2">Il est impossible de supprimer cet employé, c'est un chef de projet !<h4>
						<button type="button" class="btn btn-danger-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
	</div>
	<script src="../../../node_modules/to_excel.js"></script>
	<script src="../src/js/vendors.min.js"></script>
	<script src="../src/js/pages/chat-popup.js"></script>
    <script src="../../../assets/icons/feather-icons/feather.min.js"></script>	
	<script src="../../../assets/vendor_components/datatable/datatables.min.js"></script>
    <script src="../../../assets/vendor_components/tiny-editable/mindmup-editabletable.js"></script>
    <script src="../../../assets/vendor_components/tiny-editable/numeric-input-example.js"></script>
	<script src="../src/js/pages/data-table.jss"></script>
	<!-- edulearn App -->
	<script src="../src/js/demo.js"></script>
	<script src="../src/js/template.js"></script>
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
		

		$('#generer_excel').click(function(){
			var table = document.getElementById("example1");
			var workbook = XLSX.utils.book_new();
			var worksheet = XLSX.utils.table_to_sheet(table);
			XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");
			XLSX.writeFile(workbook, "Liste_des_employées.xlsx");
		})

		tippy('#update_tippy', {
    		content: "<i>Modifier les informations d'employée</i>",
     		allowHTML:true,
     		placement:'bottom',
     		duration:'3',// =>3s
     		delay:'1', // le temp nessessaire pour aparaitre de message
		});
		tippy('#delete_tippy', {
    		content: "<i>Supprimer l'employée</i>",
     		allowHTML:true,
     		placement:'bottom',
     		duration:'3',// =>3s
     		delay:'1', // le temp nessessaire pour aparaitre de message
		});
		tippy('#display_tippy', {
    		content: "<i>Afficher les informations de l'employée</i>",
     		allowHTML:true,
     		placement:'bottom',
     		duration:'3',// =>3s
     		delay:'1', // le temp nessessaire pour aparaitre de message
		});
	</script>
	<script src="../../../assets/vendor_components/bootstrap-select/dist/js/bootstrap-select.js"></script>
	<script src="../../../assets/vendor_components/bootstrap-select/dist/js/bootstrap-select.js"></script>
	<script src="../../../assets/vendor_components/select2/dist/js/select2.full.js"></script>
	<script src="../src/js/pages/test.js"></script>
	<script src="../../../assets/vendor_components/select2/dist/js/select2.full.js"></script>
	<script src="../../../node_modules/to_excel.js"></script>
</div>
</body>
</html>