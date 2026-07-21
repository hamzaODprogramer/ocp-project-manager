<?php
    require_once('../classes/contact.php');
    $liste = [];
    foreach(Contact::SHOW($_GET['emetteur'],$_GET['recepteur']) as $message){
        $liste [] = [$message->id,$message->emetteur,$message->recepteur,$message->message,$message->date];
    }
    echo json_encode($liste);
?> 