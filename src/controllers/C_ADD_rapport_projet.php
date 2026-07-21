<?php
    require_once("../classes/projet.php");
    extract($_POST);
    $success = Projet::VALIDATE_PROJECT($_GET['cin'],$_GET['id'],$rapport);
    header("location:../template/vertical/main/projet_chef.php?add_success=$success");
?>