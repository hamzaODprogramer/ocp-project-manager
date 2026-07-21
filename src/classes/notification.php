<?php
    require_once('DAO.php');
    class Notification {
        private $id;
        private $type;
        private $cin;
        private $message;
        private $icon;
        private $date;

        public function __construct($id,$type,$cin,$message,$icon,$date){
            $this->id   = $id  ;  $this->type    = $type;
            $this->cin  = $cin ;  $this->message = $message;
            $this->icon = $icon;  $this->date    = $date;
        }

        public function __get($prop){
            switch($prop){
                case 'id'      : return $this->id;break;
                case 'type'    : return $this->type;break;
                case 'cin'     : return $this->cin;break;
                case 'message' : return $this->message;break;
                case 'icon'    : return $this->icon;break;
                case 'date'    : return $this->date;break;
                default        : null;
            }
        }

        static function SHOW_ADMIN(){
            $db = new DAO();
            return $db->afficher_notification_admin();
        }

        static function SHOW_EMPLOYE(){
            $db = new DAO();
            return $db->afficher_notification_employe();
        }

        static function SHOW_EMPLOYE_BY_CIN($cin){
            $db = new DAO();
            return $db->afficher_notification_employe_par_cin($cin);
        }

        static function DELETE_ADMIN_NOTIFICATION(){
            $db = new DAO();
            return $db->supprimer_notification_admin();
        }

    }
?>