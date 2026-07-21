<?php
    require('../classes/employe.php');
    extract($_POST); 
    $image_location = $_FILES['image']['tmp_name'];
    $image_chemain  = $_FILES['image']['name'];
    $image_uplode   = $cin.$image_chemain;
    if(strlen($image_location)>0){
        $success = Employe::UPDATE($cin,$nom,$prenom,$sex,$poste,$date,$lieu,$telephone,$email,$adresse,$image_uplode);
        move_uploaded_file($image_location,'../images/employe/'.$image_uplode);
    }else{
        $success = Employe::UPDATE($cin,$nom,$prenom,$sex,$poste,$date,$lieu,$telephone,$email,$adresse,Employe::GET_IMG_BY_ID($cin));
    }
    header("location:../template/vertical/main/afficher_employe.php?update_success=$success");
?>