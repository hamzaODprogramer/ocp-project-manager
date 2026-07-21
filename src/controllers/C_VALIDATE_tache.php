<?php
    require_once('../classes/tache.php');
    $success = Tache::VALIDTE_TASK($_GET['id_tache'],$_GET['id_projet']);
    if($success) echo "yes";
?>