<?php
    require('../classes/tache.php');
    extract($_POST);
    $success = Tache::UPDATE($_GET['id'],$titre,$rang,$duree,$description,$heure_debut,$heure_fin);
    header("location:../template/vertical/main/afficher_projet.php?update_task_success=$success");
?>