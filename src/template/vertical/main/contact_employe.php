<?php
	session_start();
	require_once('../../../classes/employe.php');
	require_once('../../../classes/contact.php');
	$employe 	   = Employe::GET_EMPLOYE_BY_CIN($_SESSION['cin']);
	$liste_employe = Employe::SHOW();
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

    <title>messagerie</title>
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
			  <span class="light-logo"><img  src="../../../images/download-removebg-preview (4).png" alt="logo"></span>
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
  <div class="content-wrapper mt-70 ">
	  <div class="container-full">
		<!-- Main content -->
			<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">contact</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item active" aria-current="page">contact</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</div>
		<section class="content">
			<div class="row">
				<div class="col-lg-4 col-12">
					<div class="box" style="height:793px;" >
						<div class="box-header p-10">
							<h3 class="ml-200" >Contacts</h3>
						</div>
						<div class="box-body">
							<!-- Tab panes -->
							<div class="tab-content">
								<div class="tab-pane active" id="messages" role="tabpanel">
									<!-- start search box -->
									<div class="app-search">
										<div class="mb-15 position-relative">
											<input onkeyup="search_contact(this.value)" type="text" class="form-control" placeholder="contact ...." />
											<span class="mdi mdi-magnify search-icon"></span>
										</div>
									</div>
									<!-- end search box -->
									<div class="chat-box-one-side3">
										<div class="media-list media-list-hover">
											<?php foreach($liste_employe as $employe){ ?>
												<?php if($employe->cin != $_SESSION['cin']){ ?>
													<a onclick="display_contact('<?=$_SESSION['cin']?>','<?=$employe->cin?>','<?=$employe->prenom.' '.$employe->nom?>','<?= $employe->image ?>','<?= $employe->etat ?>')" href="javascript:void(0);" class="media p-0 contact">
														<input type="text" style="display:none; " value="<?= $employe->cin ?>">
														<input type="text" style="display:none; " value="<?= $employe->prenom.' '.$employe->nom  ?>" />
														<input type="text" style="display:none; " value="<?= $employe->image ?>" />
														<input type="text" style="display:none; " value="<?= $employe->etat ?>" />
														<span style="display:none;" class="contact_search"><?= $employe->prenom.' '.$employe->nom ?></span>
														<div class="w-p100 d-flex align-items-center m-1 p-2">
															<img onerror="this.src = '../../../images/error/employe.png' " src="../../../images/employe/<?= $employe->image ?>" class="avatar rounded-circle bg-primary-light h-40 w-40" alt="" />
															<div class="w-p100 overflow-hidden" style="margin-left:10px;">
																<h5 class="mt-0 mb-0 fs-14 fw-600">
																	<?= $employe->prenom.' '.$employe->nom ?>
																</h5>
															</div>
														</div>
													</a>
												<?php } ?>
											<?php } ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-8 col-12">
					<div class="box">
					  <div class="box-header">
						<div class="media align-items-top p-0">
						  <img id="image" onerror="this.src = '../../../images/error/employe.png'" src="../../../images/profile.jpeg" class="avatar rounded-circle bg-primary-light h-40 w-40" alt="" />
						  </a>
							<div class="d-lg-flex d-block justify-content-between align-items-center w-p100">
								<div class="media-body mb-lg-0 mb-20">
									<p class="fs-16">
									  <a id='nom' class="hover-primary fw-600" href="#" data-bs-toggle="modal" data-bs-target="#right-modal">Sarah Kortney</a>
									</p>
									  <p class="fs-12 text-fade" id="etat" ></p>
								</div>
							</div>				  
						</div>             
					  </div>
					  <div class="box-body">
						  <div class="chat-box-one2" id="chat">
							  <div class="card no-border d-inline-block my-20 float-start me-2 no-shadow max-w-p80">										  
							  		<p class="mb-0 fs-14 fw-500 text-dark">Sarah Kortney</p>
										<div class="mt-5 card-body p-15 bg-info-light rounded10 d-inline-block">
											<div class="chat-text-start">
												<p class="mb-0 text-dark">What do you think about our plans for this product launch?</p>
											</div>
										</div>
									<p class="ps-5 mt-10 mb-0 fs-12 text-mute"><i class="me-5 fa fa-clock-o"></i>09:25</p>
							  </div>
							  <div class="clearfix"></div>
							  <div class="card no-border d-inline-block my-20 text-end float-end me-2 no-shadow max-w-p80">										  
									<p class="mb-0 fs-14 fw-500 text-dark">You</p>
									<div class="mt-5 card-body p-15 bg-primary-light rounded10 d-inline-block">
										<div class="chat-text-start">
											<p class="mb-0 text-dark">I would suggest you discuss this further with the advertising team.</p>
										</div>
									</div>
									<p class="pe-5 mt-10 mb-0 fs-12 text-mute"><i class="me-5 fa fa-clock-o"></i>09:25</p>
							  </div>
							  <div class="clearfix"></div>
						  </div>
					  </div>
					  <div class="box-footer no-border">
						 <div class="d-md-flex d-block justify-content-between align-items-center bg-white p-5 rounded10 b-1 overflow-hidden">
								<input class="form-control b-0 py-10" type="text" placeholder="message...">
								<div class="d-flex justify-content-between align-items-center mt-md-0 mt-30">
									<button onclick="send_message(this)" type="button" class="waves-effect waves-circle btn btn-circle btn-primary">
										<i class="mdi mdi-send"></i>
									</button>
								</div>
							</div>
					  </div>
					</div>
				</div>
			</div>
		</section>
		<!-- /.content -->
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
	<script>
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
		//------------------ global variable
		var distination;
		//----------------------------------
		window.onload = function (){
			var chat = document.getElementById('chat');
			chat.innerHTML = "";
			var first_contact = document.getElementsByClassName('media p-0 contact')[0];
			display_contact('<?= $_SESSION['cin'] ?>',first_contact.children[0].value,first_contact.children[1].value,first_contact.children[2].value,first_contact.children[3].value);
		}
		function search_contact(contact){
			let contacts = document.getElementsByClassName('contact_search');
			for(let i=0;i<contacts.length;i++){
				if(contacts[i].innerText.includes(contact)){
					contacts[i].parentElement.style.display = "";
				}else{
					contacts[i].parentElement.style.display = "none";
				}
			}
		}
		function display_contact(emetteur,recepteur,nom,image,etat){
			distination = recepteur;
			var name_contact  = document.getElementById('nom');
			var image_contact = document.getElementById('image');
			var chat 		  = document.getElementById('chat');
			var etat_contact  = document.getElementById('etat');
			if(etat==1) etat_contact.innerText = "en ligne";
			else etat_contact.innerText = "hors ligne";
			name_contact.innerText = nom;
			image_contact.src = "../../../images/employe/"+image; 
			chat.innerHTML = "";
			//setInterval(function(){
			var ajax = new XMLHttpRequest();
			ajax.open('GET','../../../controllers/C_DISPLAY_message.php?emetteur='+emetteur+'&recepteur='+recepteur,true);
			ajax.send();
			ajax.onreadystatechange = function(){
				if (this.readyState === 4 && this.status === 200){
					var message = JSON.parse(this.responseText);
					for (let i = 0; i < message.length; i++) {
						var date = new Date(message[i][4]);
						if(message[i][1] =='<?= $_SESSION['cin'] ?>'){
							chat.innerHTML += `<div style="margin-top:-100px;" class="card no-border d-inline-block my-20 text-end float-end me-2 no-shadow max-w-p80">										  
										<p class="mb-0 fs-14 fw-500 text-dark">moi</p>
										<div class="mt-0 card-body p-15 bg-primary-light rounded10 d-inline-block">
											<div class="chat-text-start">
												<p class="mb-0 text-dark">`+message[i][3]+`</p>
											</div>
										</div>
										<p class="pe-5 mt-10 mb-0 fs-12 text-mute"><i class="me-5 fa fa-clock-o"></i>`+date.getHours()+` : `+date.getMinutes()+`</p>
									</div>
									<div class="clearfix" style="margin-top:-100px;"></div>`;
						}else{
							chat.innerHTML += `<div style="margin-top:-100px;" class="card no-border d-inline-block my-20 float-start me-2 no-shadow max-w-p80">										  
													<p class="mb-0 fs-14 fw-500 text-dark">`+nom+`</p>
														<div class="mt-0 card-body p-15 bg-info-light rounded10 d-inline-block">
															<div class="chat-text-start">
																<p class="mb-0 text-dark">`+message[i][3]+`</p>
																<span class="id_message" style="display:none;" >`+message[i][0]+`</span>
															</div>
														</div>
													<p class="ps-5 mt-10 mb-0 fs-12 text-mute"><i class="me-5 fa fa-clock-o"></i>`+date.getHours()+` : `+date.getMinutes()+`</p>
												</div>
												<div class="clearfix" style="margin-top:-100px;"></div>`;
						}

					}
					
				}
			};
			setInterval(function(){
			$(document).ready(function () {
				$.ajax({
					type: "POST",
					url: "../../../controllers/C_DISPLAY_LAST_message.php?cin="+distination,
					dataType : 'json',
					success: function (response) {
						var chat    = document.getElementById('chat');
						var last_id = document.getElementsByClassName('id_message');
						if(response[0]!=last_id[last_id.length-1].innerText && response[1]!='<?= $_SESSION['cin'] ?>' && response[2]=='<?= $_SESSION['cin'] ?>'){
							console.log(response[0]);
							var date = new Date(response[4]);
							chat.innerHTML += `<div style="margin-top:-100px;" class="card no-border d-inline-block my-20 float-start me-2 no-shadow max-w-p80">										  
													<p class="mb-0 fs-14 fw-500 text-dark">`+nom+`</p>
														<div class="mt-0 card-body p-15 bg-info-light rounded10 d-inline-block">
															<div class="chat-text-start">
																<p class="mb-0 text-dark">`+response[3]+`</p>
																<span class="id_message" style="display:none;" >`+response[0]+`</span>
															</div>
														</div>
													<p class="ps-5 mt-10 mb-0 fs-12 text-mute"><i class="me-5 fa fa-clock-o"></i>`+date.getHours()+` : `+date.getMinutes()+`</p>
												</div>
												<div class="clearfix" style="margin-top:-100px;"></div>`;

							chat.scrollTop = chat.scrollHeight;
						}
					}
				});
			});
		    },1000)
			
		}
		function send_message(elem){
			var message = elem.parentElement.parentElement.children[0];
			var ajax = new XMLHttpRequest();
			ajax.open('GET','../../../controllers/C_ADD_message.php?emetteur=<?= $_SESSION['cin'] ?>&recepteur='+distination+'&message='+message.value,true);
			ajax.send();
			var date = new Date();
			var chat = document.getElementById('chat');
			chat.innerHTML += `<div style="margin-top:-100px;" class="card no-border d-inline-block my-20 text-end float-end me-2 no-shadow max-w-p80">										  
										<p class="mb-0 fs-14 fw-500 text-dark">moi</p>
										<div class="mt-0 card-body p-15 bg-primary-light rounded10 d-inline-block">
											<div class="chat-text-start">
												<p class="mb-0 text-dark">`+message.value+`</p>
											</div>
										</div>
										<p class="pe-5 mt-10 mb-0 fs-12 text-mute"><i class="me-5 fa fa-clock-o"></i>`+date.getHours()+` : `+date.getMinutes()+`</p>
									</div>
									<div class="clearfix" style="margin-top:-100px;"></div>`;
			chat.scrollTop = chat.scrollHeight;	
			message.value = "";
			
		}
	</script>
</body>
</html>