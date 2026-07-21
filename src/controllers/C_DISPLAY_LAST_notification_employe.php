<?php
    require_once('../classes/notification.php');
    $notification =  Notification::LAST_EMPLOYE_NOTIFICATION($_GET['cin']);
    $liste = [$notification->id,$notification->message];
    echo json_encode($liste);
?>