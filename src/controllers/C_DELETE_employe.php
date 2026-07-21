<?php
    require('../classes/employe.php');
    $path_image = Employe::GET_IMG_BY_ID($_GET['cin']);
    $success = Employe::DELETE($_GET['cin']);
    if($success==1){unlink('../images/employe/'.$path_image);}
    header("location:../template/vertical/main/afficher_employe.php?delete_success=$success");
?>