<?php
    require_once('../classes/login.php');
    $success      = Login::UPDATE_ACCOUNT($_GET['cin'],$_GET['username'],$_GET['password']);
    if($success) echo "yes";
    else echo "non";    
?>