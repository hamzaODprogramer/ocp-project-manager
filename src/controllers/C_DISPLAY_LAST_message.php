<?php
    require_once('../classes/contact.php');
    $message  = Contact::LAST_MSG($_GET['cin']);
    $liste = [$message->id,$message->emetteur,$message->recepteur,$message->message,$message->date];
    echo json_encode($liste);
?> 