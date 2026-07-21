<?php
    require_once('../classes/tache.php');
    $success = Tache::EXISTE_EMPLOYE_IN_TASK($_GET['cin_employe'],$_GET['id_tache']);
    if($success) echo "yes";
    else echo "non"
?>