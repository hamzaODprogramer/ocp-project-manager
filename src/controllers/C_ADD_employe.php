<?php
    require('../classes/employe.php');
    extract($_POST);
    $image_location = $_FILES['image']['tmp_name'];
    $image_chemain  = $_FILES['image']['name'];
    $image_uplode   = $cin.$image_chemain;
    $date_ne = new DateTime($date);
    if($date_ne->format("Y-m-d") > date("Y-m-d") or strlen($telephone)>9 or strlen($telephone)<9){
        $validation = array(
            "date_naissance" => ($date_ne->format("Y-m-d") > date("Y-m-d") ? "Date de naissance invalide" : null),
            "max_telephone"  => (strlen($telephone) > 9 ? "Les numéros de téléphone sont trop grands" : null),
            "min_telephone"  => (strlen($telephone) < 9 ? "Les numéros de téléphone sont trop petits" : null),
        );
        header("location:../template/vertical/main/ajouter_employe.php?validation=".urlencode(serialize($validation)));
        exit();
    }
    $obj = new Employe($cin,$nom,$prenom,$sex,$poste,$date,$lieu,$telephone,$email,$adresse,$image_uplode,null);
    $success = $obj->ADD();
    move_uploaded_file($image_location,'../images/employe/'.$image_uplode);
    header("location:../template/vertical/main/ajouter_employe.php?success=$success");
?>