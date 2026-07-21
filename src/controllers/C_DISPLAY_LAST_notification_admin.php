<?php
    require_once('../classes/notification.php');
    $notification =  Notification::LAST_ADMIN_NOTIFICATION();
    $liste = [$notification->id,$notification->message];
    echo json_encode($liste);
?>