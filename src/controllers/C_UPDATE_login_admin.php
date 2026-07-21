<?php
    require_once('../classes/login.php');
    extract($_POST);
    $old_password = $password;
    $new_password = password_hash($old_password,PASSWORD_DEFAULT);
    $success      = Login::UPDATE_ADMIN($username,$new_password,$email);
    header("location:../template/vertical/main/authentification_admin.php?update_success=$success");
?>