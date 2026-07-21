<?php 
    require_once('DAO.php');
    class Login {
        private $cin;
        private $username;
        private $password;
        private $email;
        public function __construct($cin,$username,$password,$email){
            $this->cin       = $cin;
            $this->username = $username;
            $this->password = $password;
            $this->email    = $email;
        }
        public function __get($prop){
            switch($prop){
                case 'cin'      : return $this->cin;break;
                case 'username' : return $this->username;break;
                case 'password' : return $this->password;break;
                case 'email'    : return $this->email;break;
                default         : null;
            }
        }
        static function AUTH_EMPLOYE($username,$password){
            $db = new DAO();
            return $db->connexion_employe($username,$password);
        }

        static function AUTH_ADMIN($username){
            $db = new DAO();
            return $db->connexion_admin($username);
        }

        static function LOGOUT_EMPLOYE($cin){
            $db = new DAO();
            $db->deconnexion_employe($cin);
        }

        static function SHOW_ADMIN(){
            $db = new DAO();
            return $db->afficher_compte_admin();
        }
        static function UPDATE_ADMIN($username,$password,$email){
            $db = new DAO();
            return $db->modifier_compte_admin($username,$password,$email);
        }
        static function SHOW_ACCOUNT(){
            $db = new DAO();
            return $db->afficher_compte_employe();
        }
        static function UPDATE_ACCOUNT($cin,$username,$password){
            $db = new DAO();
            return $db->modifier_compte_employe($cin,$username,$password);
        }

        static function RESET_PWD($type,$email){
            $db = new DAO();
            return $db->reset_password($type,$email);
        }
    }
?>