<?php
    require('../classes/tache.php');
    extract($_POST);
    $obj = new Tache('',$_GET['id_projet'],$titre,$rang,$duree,$description,null,$heure_debut,$heure_fin);
    $success = $obj->ADD();
    header("location:../template/vertical/main/afficher_projet.php?task_add_success=$success");
?>