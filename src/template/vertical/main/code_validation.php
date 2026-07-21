<?php session_start(); ?>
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
    <title>code de vérification</title>
	<script src="../src/js/loader.js"></script>
	<!-- Vendors Style-->
	<link rel="stylesheet" href="../src/css/vendors_css.css">
	  
	<!-- Style-->  
	<link rel="stylesheet" href="../src/css/style.css">
	<link rel="stylesheet" href="../src/css/skin_color.css">	

</head>
<?php if(isset($_GET['email_success'])){
			if($_GET['email_success'] == 1){
				echo "<script type='text/javascript'>
					$(function(){
					$('#code_success').modal('show');});
					</script>";
			}
	}
?>
<body class="hold-transition theme-primary bg-img" style="background-image: url(../../../images/auth-bg/bg-16.jpg)">
	
	<div class="container h-p100">
		<div class="row align-items-center justify-content-md-center h-p100">
			
			<div class="col-12">
				<div class="row justify-content-center g-0">
					<div class="col-lg-5 col-md-5 col-12">						
						<div class="bg-white rounded10 shadow-lg">
							<div class="content-top-agile p-20 pb-0">
								<h4 class="mb-10 fw-600" style="color:#96be00;">Entrez le code de vérification qui a été envoyé à votre adresse e-mail</h4>
							</div>
							<div class="p-40">
									<div class="form-group">
										<div class="input-group mb-3">
											<span class="input-group-text bg-transparent"><i class="fa fa-pencil" aria-hidden="true"></i></span>
											<input required id="code" name="number" type="number" min="1111" max="9999" class="form-control ps-15 bg-transparent" style="color:#96be00;" placeholder="code de validation">
										</div>
									</div>
									  <div class="row">
										<div class="col-12 text-center">
										  <button onclick="check_code()"  class="btn w-p100 mt-10" style="background-color:#96be00;color:white;">vérifier</button>
										</div>
										<!-- /.col -->
									  </div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>	
	<div id="code_success" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-sm">
			<div class="modal-content modal-filled bg-success">
				<div class="modal-body p-4">
					<div class="text-center text-white">
						<i class="fa fa-check fs-36"></i>
						<h4 class="mt-2">Le code de vérification a été envoyé à votre adresse e-mail</h4>
						<button type="button" class="btn btn-success-light my-2" data-bs-dismiss="modal">Continue</button>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div>
    <script>
        function check_code(){
            if(document.getElementById('code').value == <?= $_SESSION['code'] ?>){
                window.location.href = "index_admin.php";
            }else{
                alert('code de validation incorrect');
            }
        }
    </script>


	<!-- Vendor JS -->
	<script src="../src/js/vendors.min.js"></script>
	<script src="../src/js/pages/chat-popup.js"></script>
    <script src="../../../assets/icons/feather-icons/feather.min.js"></script>	

</body>
</html>
