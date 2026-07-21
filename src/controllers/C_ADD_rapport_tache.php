<?php 
    require_once('../classes/tache.php');
    extract($_POST);
    $success = Tache::ADD_REPORT($_GET['cin'],$_GET['id'],$rapport);
    header("location:../template/vertical/main/projet_employe.php?add_success=$success");
?>