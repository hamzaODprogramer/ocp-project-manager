<?php
    require_once('../classes/employe.php');
    $success = Employe::EMPLOYE_IN_TRAVAIL($_GET['cin']);
    if($success) echo 1;
?>