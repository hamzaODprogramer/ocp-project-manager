<?php
    require_once("../classes/login.php");
    extract($_POST);
    if($type == "employe"){
        $row = Login::AUTH_EMPLOYE($username,$password);
        if($row[0]){
            header("location:../template/vertical/main/index_employe.php");
            session_start();
            $_SESSION['cin'] = $row[1];
        }else{
            header("location:../template/vertical/main/connexion.php");
        }
    }else{
        $row = Login::AUTH_ADMIN($username);
        if($row[0]){
            if(password_verify(strval($password),$row[1])){
                header("location:../template/vertical/main/index_admin.php");
            }else{
                header("location:../template/vertical/main/connexion.php");
            }
        }else{
            header("location:../template/vertical/main/connexion.php");
        }
    }
?>