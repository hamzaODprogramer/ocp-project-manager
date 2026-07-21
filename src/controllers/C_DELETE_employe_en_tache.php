<?php
    require_once('../classes/tache.php');
    $success = Tache::REMOVE_EMPLOYE_FROM_TASK($_GET['cin_employe'],$_GET['id_tache']);
    echo $success;
    
?>