<?php
    require_once('DAO.php');
    class Projet {
        private $id;
        private $titre;
        private $chef;
        private $date_debut;
        private $date_fin;
        private $budget;
        private $description;
        private $image;
        private $etat;
        private $rapport;
        public function __construct($id,$cin,$titre,$date_debut,$date_fin,$budget,$description,$image,$etat,$rapport){
            $this->id          = $id;
            $this->chef        = $cin;
            $this->titre       = $titre;
            $this->date_debut  = $date_debut;
            $this->date_fin    = $date_fin;
            $this->budget      = $budget;
            $this->description = $description;
            $this->image       = $image;
            $this->etat        = $etat;
            $this->rapport     = $rapport;
        } 

        public function __get($prop){
            switch($prop){
                case 'id'          : return $this->id;break;
                case 'chef'        : return $this->chef;break;
                case 'titre'       : return $this->titre;break;
                case 'date_debut'  : return $this->date_debut;break;
                case 'date_fin'    : return $this->date_fin;break;
                case 'budget'      : return $this->budget;break;
                case 'description' : return $this->description;break;
                case 'image'       : return $this->image;break;
                case 'etat'       : return $this->etat;break;
                default            : null;
            }
        }

        public function ADD(){
            $db = new DAO();
            return $db->ajouter_projet($this->chef,$this->titre,$this->date_debut,$this->date_fin,$this->budget,$this->description,$this->image,null);
        }

        public function SHOW(){
            $db = new DAO();
            return $db->afficher_projet();
        }

        static function SHOW_REPORT($id){
            $db = new DAO();
            return $db->afficher_rapport_projet($id);
        }

        static function DELETE($id){
            $db = new DAO();
            return $db->supprimer_projet($id);
        }
        
        static function UPDATE($id,$cin,$titre,$date_debut,$date_fin,$budget,$description,$image){
            $db = new DAO();
            return $db->modifier_projet($id,$cin,$titre,$date_debut,$date_fin,$budget,$description,$image);
        }

        static function UPDATE_REPORT($id,$rapport){
            $db = new DAO(); 
            return $db->modifier_rapport_projet($id,$rapport);
        }
        
        static function VALIDATE_PROJECT($cin,$id,$rapport){
            $db = new DAO();
            return $db->valider_projet($cin,$id,$rapport);
        }

        static function STATUS_PROJET($id){
            $db = new DAO();
            return $db->avance_projet($id);
        }

        static function GET_PROJECT_BY_ID($id){
            $db = new DAO();
            return $db->recuperer_projet_id($id);
        }

        static function GET_IMG_BY_ID($id){
            $db = new DAO();
            return $db->recuperer_image_projet($id)->fetch()[0];
        }

        public function LAST_ID(){
            $db = new DAO();
            return $db->derniere_id_projet()->fetch()[0];
        }
    }
?>