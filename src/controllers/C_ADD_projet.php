<?php
    require('../classes/projet.php');
    extract($_POST);
    $image_location = $_FILES['image']['tmp_name'];
    $image_chemain  = $_FILES['image']['name'];
    $image_uplode   = Projet::LAST_ID().$image_chemain;
    $date_max = new DateTime($date_fin);
    $date_min = new DateTime($date_debut);
    if($date_min->format("Y-m-d") < date('Y-m-d') or $date_min->format("Y-m-d")>$date_max->format("Y-m-d")){
        $validation = array(
            "date_debut" => ($date_min->format("Y-m-d") < date('Y-m-d') ? "Date de debut invalide" : null),
            "date_up"    => ($date_min->format("Y-m-d") > $date_max->format("Y-m-d") ? "La date de début est supérieure à la date de fin" : null),
        );
        header("location:../template/vertical/main/ajouter_projet.php?validation=".urlencode(serialize($validation)));
        exit();
    }
    $obj = new Projet(null,$chef,$titre,$date_debut,$date_fin,$budget,$description,$image_uplode,null,null);
    $success = $obj->ADD();
    move_uploaded_file($image_location,'../images/projet/'.$image_uplode);
    header("location:../template/vertical/main/ajouter_projet.php?success=$success");
?>