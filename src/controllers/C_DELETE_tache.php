<?php    
    require_once('../classes/tache.php');
    $success = Tache::DELETE($_GET['id']);
    header("location:../template/vertical/main/afficher_projet.php?delete_task_success=$success");
?>