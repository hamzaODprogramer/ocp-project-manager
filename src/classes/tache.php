<?php
    require_once('DAO.php');
    class Tache {
        private $id;
        private $id_tache;
        private $id_projet;
        private $titre;
        private $rang;
        private $duree;
        private $description;
        private $etat;
        private $heure_debut;
        private $heure_fin;
        public function __construct($id_tache,$id_projet,$titre,$rang,$duree,$description,$etat,$heure_debut,$heure_fin){
            if ($id_tache!= '' ) $this->id = $id_tache;
            $this->id_projet   = $id_projet;
            $this->titre       = $titre;
            $this->rang        = $rang;
            $this->duree       = $duree;
            $this->description = $description;
            $this->etat        = $etat;
            $this->heure_debut = $heure_debut;
            $this->heure_fin   = $heure_fin;
        }

        public function __get($prop){
            switch ($prop) {
                case 'id'          : return $this->id;break;
                case 'id_projet'   : return $this->id_projet;break;
                case 'titre'       : return $this->titre;break;
                case 'rang'        : return $this->rang;break;
                case 'duree'       : return $this->duree;break;
                case 'description' : return $this->description;break;
                case 'etat'        : return $this->etat;break;
                case 'heure_debut' : return $this->heure_debut;break;
                case 'heure_fin'   : return $this->heure_fin;break;
                default            : null;
            }
        }

        public function ADD(){
            $db = new DAO();
            return $db->ajouter_tache($this->id_projet,$this->titre,$this->rang,$this->duree,$this->description,$this->heure_debut,$this->heure_fin);
        }

        public function ADD_REPORT($cin,$id,$rapport){
            $db = new DAO();
            return $db->ajouter_rapport_tache($cin,$id,$rapport);
        }
        public function SHOW(){
            $db = new DAO();
            return $db->afficher_tache();
        }

        static function SHOW_REPORT($cin,$id){
            $db = new DAO();
            return $db->afficher_rapport_tache($cin,$id);
        }

        static function UPDATE($id,$titre,$rang,$duree,$description,$heure_debut,$heure_fin){
            $db = new DAO();
            return $db->modifier_tache($id,$titre,$rang,$duree,$description,$heure_debut,$heure_fin);
        }

        static function UPDATE_REPORT($cin,$id,$rapport){
            $db = new DAO();
            return $db->modifier_rapport_tache($cin,$id,$rapport);
        }

        static function DELETE($id){
            $db = new DAO();
            return $db->supprimer_tache($id);
        }

        static function VALIDTE_TASK($id_tache,$id_projet){
            $db = new DAO();
            return $db->valider_tache($id_tache,$id_projet);
        }

        static function ADD_EMPLOYE_TO_TASK($cin_employe,$id_tache){
            $db = new DAO();
            return $db->ajouter_employe_tache($cin_employe,$id_tache);
        }

        static function REMOVE_EMPLOYE_FROM_TASK($cin_employe,$id_tache){
            $db = new DAO();
            return $db->supprimer_employe_tache($cin_employe,$id_tache);
        }

        static function EXISTE_EMPLOYE_IN_TASK($cin_employe,$id_tache){
            $db = new DAO();
            return $db->exsiste_employe_tache($cin_employe,$id_tache); 
        }
    }
?>