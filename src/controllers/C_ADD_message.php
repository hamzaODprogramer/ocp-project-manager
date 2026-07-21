<?php
    require_once('../classes/contact.php');
    $obj = new Contact(null,$_GET['emetteur'],$_GET['recepteur'],$_GET['message'],null);
    $obj->ADD();
?>