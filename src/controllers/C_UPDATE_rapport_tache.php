<?php 
    require_once('../classes/tache.php');
    extract($_POST);
    $success = Tache::UPDATE_REPORT($_GET['cin'],$_GET['id'],$rapport);
    header("location:../template/vertical/main/projet_employe.php?update_success=$success");
?>