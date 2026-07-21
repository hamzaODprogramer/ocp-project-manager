<?php
    require('../classes/projet.php');
    $path_image = Projet::GET_IMG_BY_ID($_GET['id']);
    $success = Projet::DELETE($_GET['id']);
    if($success) unlink('../images/projet/'.$path_image);
    header("location:../template/vertical/main/afficher_projet.php?delete_success=$success");
?>