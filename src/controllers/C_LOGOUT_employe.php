<?php
    session_start();
    require_once('../classes/login.php');
    Login::LOGOUT_EMPLOYE($_SESSION['cin']);
    session_destroy();
    header("location:../template/vertical/main/connexion.php");
?>