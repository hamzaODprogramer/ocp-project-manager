<?php
    require_once('DAO.php');
    class Page{

       static function STATISTICS(){
            $db = new DAO();
            return $db->statistiques();
       }

       static function LAST_ADD(){
            $db = new DAO();
            return $db->derniere_ajoute();
       }

    }
?>