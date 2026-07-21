<?php
    require_once('../classes/login.php');
    extract($_POST);
    $reset = Login::RESET_PWD($_GET['type'],$email);
    if($reset[0]){
        if($reset[1] == "employe"){
            header('location:../template/vertical/main/password_employe_reset.php?username='.$reset[2][0].'&password='.$reset[2][1].'&email='.$email);
        }else if($reset[1] == "admin"){
            header('location:../template/vertical/main/password_admin_reset.php?email='.$email);
        }
    }else{
        header('location:../template/vertical/main/connexion.php?email_success=0');
    }
?>