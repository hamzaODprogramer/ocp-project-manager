<?php
    require_once('../classes/projet.php');
    extract($_POST);
    $success = Projet::UPDATE_REPORT($_GET['id'],$rapport);
    header("location:../template/vertical/main/projet_chef.php?update_success=$success");
?>