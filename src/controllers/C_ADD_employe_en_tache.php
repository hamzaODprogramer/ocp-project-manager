<?php
    require_once('../classes/tache.php');
    $success = Tache::ADD_EMPLOYE_TO_TASK($_GET['cin_employe'],$_GET['id_tache']);
    echo $success;
?>