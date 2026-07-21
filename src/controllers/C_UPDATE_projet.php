<?php
    require('../classes/projet.php');
    extract($_POST); 
    $image_location = $_FILES['image']['tmp_name'];
    $image_chemain  = $_FILES['image']['name'];
    $image_uplode   = (Projet::LAST_ID()+1).$image_chemain;
    if(strlen($image_location)>0){
        $success = Projet::UPDATE($_GET['id'],$chef,$titre,$date_debut,$date_fin,$budget,$description,$image_uplode);
        move_uploaded_file($image_location,'../images/projet/'.$image_uplode);
    }else{
        $success = Projet::UPDATE($_GET['id'],$chef,$titre,$date_debut,$date_fin,$budget,$description,Projet::GET_IMG_BY_ID($_GET['id']));
    }
    header("location:../template/vertical/main/afficher_projet.php?update_success=$success");
?>