<?php
    require_once('DAO.php');
    class Contact {
        private $id;
        private $emetteur;
        private $recepteur;
        private $message;
        private $date;

        public function __construct($id,$emetteur,$recepteur,$message,$date){
            $this->id        = $id;
            $this->emetteur  = $emetteur;
            $this->recepteur = $recepteur;
            $this->message   = $message;
            $this->date      = $date;
        }

        public function __get($prop){
            switch($prop){
                case 'id'        : return $this->id;break;
                case 'emetteur'  : return $this->emetteur;break;
                case 'recepteur' : return $this->recepteur;break;
                case 'message'   : return $this->message;break;
                case 'date'      : return $this->date;break;
                default          : null;
            }
        }

        public function ADD(){
            $db = new DAO();
            $db->ajouter_message($this->emetteur,$this->recepteur,$this->message);
        }

        public function SHOW($emetteur,$recepteur){
            $db = new DAO();
            return $db->afficher_message($emetteur,$recepteur);
        }

        public function LAST_MSG($cin){
            $db = new DAO();
            return $db->afficher_derniere_message($cin);
        } 
    }
?>