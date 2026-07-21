<?php
    require_once('DAO.php');
    class Employe{
        private $cin;
        private $nom;
        private $prenom;
        private $sex;
        private $poste;
        private $date;
        private $lieu;
        private $telephone;
        private $email;
        private $adresse;
        private $image;
        private $etat;
        public function __construct($cin,$nom,$prenom,$sex,$poste,$date,$lieu,$telephone,$email,$adresse,$image,$etat){
            $this->cin    = $cin    ; $this->nom       = $nom       ; 
            $this->prenom = $prenom ; $this->sex       = $sex       ;
            $this->poste   = $poste ; $this->date      = $date      ;
            $this->lieu   = $lieu   ; $this->telephone = $telephone ;
            $this->email  = $email  ; $this->adresse   = $adresse   ;
            $this->image  = $image  ; $this->etat      = $etat      ;
        }
        public function __get($prop){
            switch ($prop) {
                case 'cin'       : return $this->cin;break; 
                case 'nom'       : return $this->nom;break; 
                case 'prenom'    : return $this->prenom;break; 
                case 'sex'       : return $this->sex;break; 
                case 'poste'     : return $this->poste;break; 
                case 'date'      : return $this->date;break; 
                case 'lieu'      : return $this->lieu;break; 
                case 'email'     : return $this->email;break; 
                case 'telephone' : return $this->telephone;break; 
                case 'adresse'   : return $this->adresse;break; 
                case 'image'     : return $this->image;break; 
                case 'etat'      : return $this->etat;break; 
                default          : null;
            }
        }
        public function ADD(){
            $db = new DAO();
            return $db->ajouter_employe($this->cin,$this->nom,$this->prenom,$this->sex,$this->poste,$this->date,$this->lieu,$this->telephone,$this->email,$this->adresse,$this->image);
        }
        static function SHOW(){
            $db = new DAO();
            return $db->afficher_employe();
        }
        static function SHOW_PROJECT_OF_EMPLOYE($cin){
            $db = new DAO();
            return $db->afficher_projets_employe($cin);
        }
        static function SHOW_TASK_OF_EMPLOYE($cin){
            $db = new DAO();
            return $db->afficher_taches_employe($cin);
        }
        static function SHOW_PROJECT_CHEF($cin){
            $db = new DAO();
            return $db->afficher_projet_chef($cin);
        }
        static function GET_EMPLOYE_BY_CIN($cin){
            $db = new DAO();
            return $db->afficher_employe_par_cin($cin);
        }
        static function UPDATE($cin,$nom,$prenom,$sex,$poste,$date,$lieu,$telephone,$email,$adresse,$image){
            $db = new DAO();
            return $db->modifier_employe($cin,$nom,$prenom,$sex,$poste,$date,$lieu,$telephone,$email,$adresse,$image);
        }
        static function DELETE($cin){
            $db = new DAO();
            return $db->supprimer_employe($cin);
        }
        static function EMPLOYE_IN_TASK($id_tache,$id_projet){
            $db = new DAO();
            return $db->afficher_employe_travail($id_tache,$id_projet);
        }
        static function GET_IMG_BY_ID($cin){
            $db = new DAO();
            return $db->recuperer_image_employe($cin)->fetch()[0];
        }
        static function EMPLOYE_IN_TRAVAIL($cin){
            $db = new DAO();
            return $db->check_employe_travail($cin);
        }
        static function LIST_CITY(){
            $db = new DAO();
            return $db->recuperer_tout_ville();
        }
        static function HISTORY_PROJECT($cin){  
            $db = new DAO();
            return $db->afficher_histoire_projet($cin);
        }
        static function HISTORY_TASK($cin){  
            $db = new DAO();
            return $db->afficher_histoire_tache($cin);
        }
    }
?>