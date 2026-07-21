<?php
    require_once('employe.php');
    require_once('projet.php');
    require_once('tache.php');
    require_once('login.php');
    require_once('contact.php');
    require_once('notification.php');
    class DAO {

        public function Connexion_DB(){
            return new PDO("mysql:host=localhost;dbname=stage_ocp","root","");
        }

          //-----------------------------------------------------------------------------------------------------//
         //                               ######### EMPLOYE ########                                            //                     
        //-----------------------------------------------------------------------------------------------------//
        public function ajouter_employe($cin,$nom,$prenom,$sex,$poste,$date,$lieu,$telephone,$email,$adresse,$image){
            $db     = $this->Connexion_DB();
            $insert = $db->prepare('insert into employe (cin_employe,nom_employe,prenom_employe,sex_employe,poste_employe,date_naissance_,lieu_naissance_,telephone_employe,email_employe,adresse_employe,image_employe) values(?,?,?,?,?,?,?,?,?,?,?)');
            $link   = $db->prepare("insert into compte values (?,?,?,?)");
            $success = $insert->execute(array($cin,$nom,$prenom,$sex,$poste,$date,$lieu,'+212 '.$telephone,$email,$adresse,$image));
            if($success){
                $link->execute(array($nom.$prenom,time().rand(1,1000),$email,$cin));
                $this->ajouter_notification("employe",null,"nouveau employé : ".$prenom.' '.$nom,"fa fa-user text-info");
            } 
            return $success;
        }

        public function afficher_employe(){
            $db      = $this->Connexion_DB();
            $select  = $db->prepare('select * from employe');
            $select->execute(); 
            $liste   = [];
            while($row = $select->fetch()){
                $liste[] = new Employe($row['cin_employe'],$row['nom_employe'],$row['prenom_employe'],$row['sex_employe'],$row['poste_employe'],$row['date_naissance_'],$row['lieu_naissance_'],$row['telephone_employe'],$row['email_employe'],$row['adresse_employe'],$row['image_employe'],$row['etat_employe']);
            }
            return $liste;
        }

        public function afficher_employe_par_cin($cin){
            $db = $this->Connexion_DB();
            $select  = $db->prepare('select * from employe where cin_employe = ?');
            $select->execute(array($cin)); 
            $row = $select->fetch();
            return new Employe($row['cin_employe'],$row['nom_employe'],$row['prenom_employe'],$row['sex_employe'],$row['poste_employe'],$row['date_naissance_'],$row['lieu_naissance_'],$row['telephone_employe'],$row['email_employe'],$row['adresse_employe'],$row['image_employe'],null);
        }

        public function afficher_employe_travail($id_tache,$id_projet){
            $db = $this->Connexion_DB();
            $select = $db->prepare("SELECT employe.cin_employe , employe.nom_employe  , employe.prenom_employe , employe.image_employe  from (((tache NATURAL JOIN travail ) join projet on tache.id_projet = projet.id_projet ) join employe on employe.cin_employe = travail.cin_employe ) WHERE travail.id_tache = ? and projet.id_projet = ?");
            $select->execute(array($id_tache,$id_projet));
            $liste = [];
            while($row = $select->fetch()){
                $liste[] = new Employe($row['cin_employe'],$row['nom_employe'],$row['prenom_employe'],null,null,null,null,null,null,null,$row['image_employe'],null);
            }
            return $liste;
        }

        public function afficher_projets_employe($cin){
            $db = $this->Connexion_DB();
            $select = $db->prepare("SELECT DISTINCT(projet.id_projet) , image_projet,titre_projet,date_debut_projet_,budget_,description_projet_,date_fin_projet,etat_projet from ((travail NATURAL join tache) join projet on tache.id_projet = projet.id_projet) WHERE travail.cin_employe = ? ");
            $select->execute(array($cin));
            $liste = [];
            while($row = $select->fetch()){
                $liste [] = new Projet($row['id_projet'],null,$row['titre_projet'],$row['date_debut_projet_'],$row['date_fin_projet'],$row['budget_'],$row['description_projet_'],$row['image_projet'],$row['etat_projet'],null);
            }
            return $liste;
        }

        public function afficher_projet_chef($cin){
            $db = $this->Connexion_DB();
            $select = $db->prepare('select * from projet where cin_employe = ? ');
            $select->execute(array($cin));
            $liste = [];
            while($row = $select->fetch()){
                $liste [] = new Projet($row['id_projet'],$row['cin_employe'],$row['titre_projet'],$row['date_debut_projet_'],$row['date_fin_projet'],$row['budget_'],$row['description_projet_'],$row['image_projet'],$row['etat_projet'],$row['rapport_projet']);
            }
            return $liste;
        }

        public function afficher_taches_employe($cin){
            $db = $this->Connexion_DB();
            $select = $db->prepare("SELECT * from (travail NATURAL JOIN tache) where travail.cin_employe = ? order by rang_tache");
            $select->execute(array($cin));
            $liste = [];
            while($row = $select->fetch()){
                $liste [] = new Tache($row['id_tache'],$row['id_projet'],$row['titre_tache'],$row['rang_tache'],$row['duree__tache'],$row['description_tache'],$row['etat_tache'],$row['heure_debut_tache'],$row['heure_fin_tache']);
            }
            return $liste;
        }

        public function modifier_employe($cin,$nom,$prenom,$sex,$poste,$date,$lieu,$telephone,$email,$adresse,$image){
            $db     = $this->Connexion_DB();
            $update = $db->prepare('update employe set  nom_employe = ? ,	prenom_employe=? , sex_employe=? , poste_employe=? , date_naissance_=? , lieu_naissance_=? ,	telephone_employe=? ,	email_employe=?,adresse_employe=? ,image_employe=? where cin_employe=?');
            $success = $update->execute(array($nom,$prenom,$sex,$poste,$date,$lieu,$telephone,$email,$adresse,$image,$cin));
            $link = $db->prepare("update compte set email_compte = ? where cin_employe = ?");
            if($success)  $link->execute(array($email,$cin));
            return $success;
        }
        public function supprimer_employe($cin){
            $db     = $this->Connexion_DB();
            $delete = $db->prepare("delete from employe where cin_employe = ?");
            if(!$this->check_chef_projet($cin)) return $delete->execute(array($cin));
            else return 2;
        }

        public function recuperer_image_employe($cin){
            $db     = $this->Connexion_DB();
            $select = $db->prepare('select image_employe from employe where cin_employe=?');
            $select->execute(array($cin));
            return $select;
        }

        public function recuperer_tout_ville(){
            $db = $this->Connexion_DB();
            $select = $db->prepare("SELECT * FROM ville");
            $select->execute();
            return $select;
        }

        public function afficher_histoire_projet($cin){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select * from histoire_projet where cin_employe = ?");
            $select->execute(array($cin));
            $liste = [];
            while($row = $select->fetch()){
                $liste [] = new Projet($row['id_histoire_projet'],null,$row['nom_projet'],$row['date_debut'],$row['date_fin'],null,null,null,null,null);
            }
            return $liste;
        } 

        public function afficher_histoire_tache($cin){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select * from histoire_tache where cin_employe = ?");
            $select->execute(array($cin));
            $liste = [];
            while($row = $select->fetch()){
                $liste [] = new Tache(null,$row['id_projet'],$row['nom_tache'],null,$row['duree_tache'],null,null);
            }
            return $liste;
        } 

        public function modifier_etat_employe($cin,$etat){
            $db = $this->Connexion_DB();
            $update = $db->prepare('update employe set etat_employe = ? where cin_employe = ?');
            $update->execute(array($etat,$cin));
        }

          //---------------------------------------------------------------------------------------------------//
         //                               ######### PROJET ########                                           //                     
        //---------------------------------------------------------------------------------------------------//
        public function ajouter_projet($cin,$titre,$date_debut,$date_fin,$budget,$description,$image){
            $db     = $this->Connexion_DB();
            $insert = $db->prepare('insert into projet (cin_employe,titre_projet,date_debut_projet_,date_fin_projet,budget_,description_projet_,image_projet) values(?,?,?,?,?,?,?)');
            $success = $insert->execute(array($cin,$titre,$date_debut,$date_fin,$budget,$description,$image));
            if($success) $this->ajouter_notification("employe",null,"nouveau projet : ".$titre,"fa fa-folder text-info");
            return $success;
        }

        public function afficher_projet(){
            $db     = $this->Connexion_DB();
            $select = $db->prepare('select * from projet');
            $select->execute(); 
            $liste   = [];
            while($row = $select->fetch()){
                $liste[] = new Projet($row['id_projet'],$row['cin_employe'],$row['titre_projet'],$row['date_debut_projet_'],$row['date_fin_projet'],$row['budget_'],$row['description_projet_'],$row['image_projet'],null,null);
            }
            return $liste;
        }

        public function afficher_rapport_projet($id){
            $db = $this->Connexion_DB();
            $select = $db->prepare('select rapport_projet from projet where id_projet = ?');
            $select->execute(array($id));
            $row = $select->fetch()[0];
            return $row;
        }

        public function recuperer_projet_id($id){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select * from projet where id_projet = ?");
            $select->execute(array($id));
            $row = $select->fetch();
            return new Projet($row['id_projet'],$row['cin_employe'],$row['titre_projet'],$row['date_debut_projet_'],$row['date_fin_projet'],$row['budget_'],$row['description_projet_'],$row['image_projet'],null,null);
        }

        public function recuperer_projet_tache($id){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select titre_projet from tache join projet on projet.id_projet = tache.id_projet where id_tache = ?");
            $select->execute(array($id));
            return $select->fetch()[0];
        }

        public function modifier_projet($id,$cin,$titre,$date_debut,$date_fin,$budget,$description,$image){
            $db     = $this->Connexion_DB();
            $update = $db->prepare('update projet set  cin_employe = ?,titre_projet=?,date_debut_projet_=?,date_fin_projet=?,budget_=?,description_projet_=? ,image_projet=? where id_projet = ?');
            return $update->execute(array($cin,$titre,$date_debut,$date_fin,$budget,$description,$image,$id)); 
        }

        public function modifier_rapport_projet($id,$rapport){
            $db = $this->Connexion_DB();
            $update = $db->prepare("update projet set rapport_projet = ? where id_projet = ?");
            return $update->execute(array($rapport,$id));
        }

        public function supprimer_projet($id){
            $db     = $this->Connexion_DB();
            //------------------ insert into table histoire
            $select_employe = $db->prepare("SELECT DISTINCT(travail.cin_employe) , projet.id_projet , projet.titre_projet , projet.date_debut_projet_ , projet.date_fin_projet from ((travail NATURAL JOIN tache) JOIN projet on projet.id_projet = tache.id_projet) where projet.id_projet = ?");
            $select_employe->execute(array($id));
            while($data = $select_employe->fetch()){
                $insert_histoire = $db->prepare('insert into histoire_projet (cin_employe,nom_projet,date_debut,date_fin) values (?,?,?,?)');
                $insert_histoire->execute(array($data['cin_employe'],$data['titre_projet'],$data['date_debut_projet_'],$data['date_fin_projet']));
            }
            //-------------------   selectionne les tache qui appartien au projet
            $select_task = $db->prepare("select id_tache from tache where id_projet = ?");
            $select_task->execute(array($id));
            //------------------    delete tout les travail qui appartien au tache => appartien au projet
            while($row = $select_task->fetch()){
                $delete_travail = $db->prepare('delete from travail where id_tache = ?');
                $delete_travail->execute(array($row['id_tache']));
            }
            //-----------------    delete tache
            $delete_task   = $db->prepare("delete from tache where id_projet = ?");
            $delete_task->execute(array($id));
            $delete = $db->prepare("delete from projet where id_projet = ?");
            return $delete->execute(array($id));
        }

        public function valider_projet($cin,$id,$rapport){
            $db = $this->Connexion_DB();
            $update = $db->prepare("update projet set etat_projet = 1 , rapport_projet = ? where cin_employe = ? and id_projet = ?");
            $success = $update->execute(array($rapport,$cin,$id));
            if($success){
                $this->ajouter_notification("admin",null,"projet validée (".$this->recuperer_projet_id($id)->titre.") ","fa fa-folder text-info");
            }
            return $success;
        }

        public function recuperer_image_projet($id){
            $db     = $this->Connexion_DB();
            $select = $db->prepare('select image_projet from projet where id_projet=?');
            $select->execute(array($id));
            return $select;
        }

        public function derniere_id_projet(){
            $db     = $this->Connexion_DB();
            $select = $db->prepare('select max(id_projet) from projet');
            $select->execute();
            return $select;
        }
        public function check_employe_travail($cin){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select * from travail where cin_employe = ?");
            $select->execute(array($cin));
            return $select->fetch();
        }
        
        public function avance_projet($id){
            $db = $this->Connexion_DB();
            $select_task_valide = $db->prepare("SELECT COUNT(*) as nombre FROM tache NATURAL JOIN projet WHERE etat_tache = 1 AND id_projet = ?");
            $select_task_valide->execute(array($id));
            $select_task = $db->prepare("SELECT COUNT(*) as nombre FROM tache NATURAL JOIN projet WHERE id_projet = ?");
            $select_task->execute(array($id));
            $nb_task_valide = $select_task_valide->fetch();
            $nb_task = $select_task->fetch();
            if (!$nb_task || !$nb_task_valide) {
                return 0;
            }
            return ($nb_task_valide['nombre'] / $nb_task['nombre'])*100;

        }  

        public function check_chef_projet($cin){
            $db = $this->Connexion_DB();
            $select = $db->prepare('select * from projet where cin_employe = ?');
            $select->execute(array($cin));
            if($select->fetch()) return 1;
            else return 0;
        }

          //-----------------------------------------------------------------------------------------------------//
         //                               ######### TACHE ########                                               //                     
        //-----------------------------------------------------------------------------------------------------//
        public function ajouter_tache($id_projet,$titre,$rang,$duree,$description,$heure_debut,$heure_fin){
            $db      = $this->Connexion_DB();
            $insert  = $db->prepare("insert into tache (id_projet,titre_tache,rang_tache,duree__tache,description_tache,heure_debut_tache,heure_fin_tache) values (?,?,?,?,?,?,?)");
            return $insert->execute(array($id_projet,$titre,$rang,$duree,$description,$heure_debut,$heure_fin));
        }

        public function ajouter_rapport_tache($cin,$id,$rapport){
            $db = $this->Connexion_DB();
            $insert = $db->prepare("insert into rapport_tache (cin_employe,id_tache,rapport_) values (?,?,?)");
            return $insert->execute(array($cin,$id,$rapport));
        }

        public function afficher_tache(){
            $db      = $this->Connexion_DB();
            $select  = $db->prepare("select * from tache");
            $select->execute();
            $liste = [];
            while($row = $select->fetch()){
                $liste[] = new Tache($row['id_tache'],$row['id_projet'],$row['titre_tache'],$row['rang_tache'],$row['duree__tache'],$row['description_tache'],$row['etat_tache'],$row['heure_debut_tache'],$row['heure_fin_tache']);
            }
            return $liste;
        }

        public function afficher_tache_id($id){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select titre_tache from tache where id_tache = ?");
            $select->execute(array($id));
            return $select->fetch()[0];
        }

        public function afficher_rapport_tache($cin,$id){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select rapport_ from rapport_tache where cin_employe = ? and id_tache = ?");
            $select->execute(array($cin,$id));
            $row = $select->fetch();
            if($row) return $row['rapport_'];
            return "";
        }

        public function modifier_rapport_tache($cin,$id,$rapport){
            $db = $this->Connexion_DB();
            $update = $db->prepare("update rapport_tache set rapport_ = ? where cin_employe=? and id_tache = ?");
            return $update->execute(array($rapport,$cin,$id));
        }

        public function valider_tache($id_tache,$id_projet){
            $db = $this->Connexion_DB();
            $update = $db->prepare("update tache set etat_tache = 1 where id_tache = ? and id_projet = ?");
            $success = $update->execute(array($id_tache,$id_projet));
            if($success){
                $this->ajouter_notification("admin",null,"Tâche validée (".$this->afficher_tache_id($id_tache).")","fa fa-tasks text-info");
            }
            return $success;
        }

        public function ajouter_employe_tache($cin_employe,$id_tache){
            $db     = $this->Connexion_DB();
            $insert = $db->prepare('insert into travail values (?,?)');
            $success = $insert->execute(array($cin_employe,$id_tache));
            if($success){
                $this->ajouter_notification("employe",$cin_employe,"Vous avez été ajouté au projet(".$this->recuperer_projet_tache($id_tache).")","fa fa-folder text-info");
            }
            return $success;
        }
        public function supprimer_tache($id){
            $db     = $this->Connexion_DB();
            $select_task = $db->prepare("SELECT * from (travail NATURAL JOIN tache) where travail.id_tache = ? ");
            $select_task->execute(array($id));
            while($row = $select_task->fetch()){
                $insert_history = $db->prepare("insert into histoire_tache (cin_employe,id_projet,duree_tache,nom_tache) values (?,?,?,?)"); 
                $insert_history->execute(array($row['cin_employe'],$row['id_projet'],$row['duree__tache'],$row['titre_tache']));
            }
            $delete = $db->prepare("delete from tache where id_tache = ?");
            $delete_travail = $db->prepare("delete from travail where id_tache = ?")->execute(array($id));
            return $delete->execute(array($id));
        }

        public function supprimer_employe_tache($cin_employe,$id_tache){
            $db     = $this->Connexion_DB();
            $delete = $db->prepare('delete from travail where cin_employe=? and id_tache=?');
            return $delete->execute(array($cin_employe,$id_tache));
        }
        public function modifier_tache($id,$titre,$rang,$duree,$description,$heure_debut,$heure_fin){
            $db     = $this->Connexion_DB();
            $update = $db->prepare('update tache set  titre_tache = ? , rang_tache = ? , duree__tache = ?,description_tache = ? ,heure_debut_tache = ?, heure_fin_tache = ? where id_tache = ? ');
            return $update->execute(array($titre,$rang,$duree,$description,$heure_debut,$heure_fin,$id)); 
        }

        public function exsiste_employe_tache($cin_employe,$id_tache){
            $db     = $this->Connexion_DB();
            $select = $db->prepare('select * from travail where cin_employe=? and id_tache=?');
            $select->execute(array($cin_employe,$id_tache));
            return $select->fetch();
        }
          //----------------------------------------------------------------------------------------------------//
         //                               ######### LOGIN ########                                             //                     
        //----------------------------------------------------------------------------------------------------//
        
        public function afficher_compte_admin(){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select username , password , email from admin where id_admin = 1");
            $select->execute();
            $compte = $select->fetch();
            return new Login(null,$compte['username'],$compte['password'],$compte['email']);
        }

        public function afficher_compte_employe(){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select * from compte");
            $select->execute();
            $liste = [];
            while($compte = $select->fetch()){
                $liste[] =  new Login($compte['cin_employe'],$compte['username_compte'],$compte['password_compte'],$compte['email_compte']);
            }
            return $liste;
        }

        public function connexion_employe($username,$password){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select * from compte where username_compte=? and password_compte=?");
            $select->execute(array($username,$password));
            $row = $select->fetch();
            if($row){
                $this->modifier_etat_employe($row['cin_employe'],1);
                return [1,$row['cin_employe']];
            }
            else return [0,null];
        }

        public function deconnexion_employe($cin){
            $db = $this->Connexion_DB();
            $update = $db->prepare("update employe set etat_employe = 0 where cin_employe = ?");
            $update->execute(array($cin));
        }

        public function connexion_admin($username){
            $db = $this->Connexion_DB();
            $select = $db->prepare('select * from admin where username=?');
            $select->execute(array($username));
            $row = $select->fetch();
            if($row) return [1,$row['password']] ;
            else return [0,null];
        }

        public function modifier_compte_admin($username,$password,$email){
            $db = $this->Connexion_DB();
            $update = $db->prepare("update admin set username = ? , password = ? , email = ? where id_admin= 1 ");
            return $update->execute(array($username,$password,$email));
        }

        public function modifier_compte_employe($cin,$username,$password){
            $db = $this->Connexion_DB();
            $update = $db->prepare("update compte set username_compte = ? , password_compte = ? where cin_employe = ? ");
            $success = $update->execute(array($username,$password,$cin));
            if($success) $this->ajouter_notification("employe",$cin,"Les informations de votre compte ont été modifiées. Vérifiez vos e-mails","fa fa-lock text-info");
            return $success;
        }

        public function reset_password($type,$email){
            $db = $this->Connexion_DB();
            $select_employe = $db->prepare("select * from compte where email_compte = ?");
            $select_admin   = $db->prepare("select * from admin where email = ?");
            $select_employe->execute(array($email));
            $select_admin->execute(array($email));
            $row = $select_employe->fetch();
            switch($type){
                case 'admin'   : if($select_admin->fetch()) return [1,"admin",[null]] ;else return [0];break;
                case 'employe' : if($row) return [1,"employe",[$row['username_compte'],$row['password_compte']]];else return [0];break;
            }
        }

          //--------------------------------------------------------------------------------------------------//
         //                               ######### PAGE ########                                            //                     
        //--------------------------------------------------------------------------------------------------//

        public function statistiques(){
            $db = $this->Connexion_DB();
            $nb_employe  = $db->prepare("select count(*) from employe");
            $nb_projet   = $db->prepare("select count(*) from projet");
            $nb_rapport  = $db->prepare("select count(*) from rapport_tache");
            $nb_message  = $db->prepare("select count(*) from message");
            $nb_homme    = $db->prepare("select count(*) from employe where sex_employe = 'homme' ");
            $nb_femme    = $db->prepare("select count(*) from employe where sex_employe = 'femme' ");
            $stat_projet = $db->prepare('SELECT MONTH(date_debut_projet_) as mois , COUNT(*) as nombre from projet where YEAR(date_debut_projet_) = '.date('Y').'  GROUP By mois');
            $nb_employe->execute();
            $nb_projet->execute();
            $nb_rapport->execute();
            $nb_message->execute();
            $nb_homme->execute();
            $nb_femme->execute();
            $stat_projet->execute();
            $liste = [];
            for($i=1;$i<=12;$i++) $liste[$i]=0;
            while($row = $stat_projet->fetch()){
                ($row['mois']==1)   ? $liste[1] =$row['nombre'] : null  ;
                ($row['mois']==2)   ? $liste[2] =$row['nombre'] : null  ;
                ($row['mois']==3)   ? $liste[3] =$row['nombre'] : null  ; 
                ($row['mois']==4)   ? $liste[4] =$row['nombre'] : null  ; 
                ($row['mois']==5)   ? $liste[5] =$row['nombre'] : null  ;
                ($row['mois']==6)   ? $liste[6] =$row['nombre'] : null  ;
                ($row['mois']==7)   ? $liste[7] =$row['nombre'] : null  ;
                ($row['mois']==8)   ? $liste[8] =$row['nombre'] : null  ;
                ($row['mois']==9)   ? $liste[9] =$row['nombre'] : null  ;
                ($row['mois']==10)  ? $liste[10]=$row['nombre'] : null  ;
                ($row['mois']==11)  ? $liste[11]=$row['nombre'] : null  ;
                ($row['mois']==12)  ? $liste[12]=$row['nombre'] : null  ;
            }
            $statistique = array(
                "nombre_employe" => $nb_employe->fetch ()[0],
                "nombre_projet"  => $nb_projet->fetch  ()[0],
                "nombre_rapport" => $nb_rapport->fetch ()[0],
                "nombre_message" => $nb_message->fetch ()[0],
                "nombre_homme"   => $nb_homme->fetch   ()[0],
                "nombre_femme"   => $nb_femme->fetch   ()[0],
                'statistique_proje' => array(
                    "jan" => $liste[1] ,
                    "fev" => $liste[2] ,
                    "mar" => $liste[3] ,
                    "avr" => $liste[4] ,
                    "mai" => $liste[5] ,
                    "jui" => $liste[6] ,
                    "jul" => $liste[7] ,
                    "aou" => $liste[8] ,
                    "sep" => $liste[9] ,
                    "oct" => $liste[10],
                    "nov" => $liste[11],
                    "dec" => $liste[12],
                )
            );
            return $statistique;
        }

        public function derniere_ajoute(){
            $db = $this->Connexion_DB();
            $d_employe = $db->prepare('select * from employe where date_ajoute_employe = (SELECT max(date_ajoute_employe) from employe)');
            $d_projet  = $db->prepare('select * from projet  where date_ajoute_projet = (SELECT max(date_ajoute_projet) from projet)');
            $d_rapport = $db->prepare('select * from rapport_tache where date_ajoute_rapport = (SELECT max(date_ajoute_rapport) from rapport_tache)');
            $d_tache   = $db->prepare('select * from tache  where date_ajoute_tache = (SELECT max(date_ajoute_tache) from tache)');
            $d_employe->execute();$d_projet->execute();$d_tache->execute();$d_rapport->execute();
            $employe = [];$projet = [];$tache = [];$rapport = [];
            while($row_employe = $d_employe->fetch()){
                $employe [0] = $row_employe['prenom_employe'     ];
                $employe [1] = $row_employe['nom_employe'        ];
                $employe [2] = $row_employe['poste_employe'      ];
                $employe [3] = $row_employe['date_ajoute_employe'];
            }
            while($row_projet = $d_projet->fetch()){
                $projet  [0] = $row_projet ['titre_projet'      ];
                $projet  [1] = $row_projet ['date_ajoute_projet' ];
            }
            while($row_tache = $d_tache->fetch()){
                $tache   [0] = $row_tache  ['titre_tache'        ];
                $tache   [1] = $row_tache  ['date_ajoute_tache'  ];
            }
            while($row_rapport = $d_rapport->fetch()){
                $rapport [0] = $row_rapport['cin_employe'        ];
                $rapport [1] = $row_rapport['date_ajoute_rapport'];
            }
            return array(
                "employe" => array(
                    "description" => ($employe) ? $employe[0].' '.$employe[1].'    ('.$employe[2].')' : '',
                    "date"    => ($employe) ? $employe[3] : ''
                ),
                "projet" => array(
                    "description" => ($projet) ? $projet[0] : '',
                    "date"    => ($projet) ? $projet[1] : ''
                ),
                "tache" => array(
                    "description" => ($tache) ? $tache[0] : '' ,
                    "date"    => ($tache) ? $tache[1] : ''
                ),
                "rapport" => array(
                    "description" => ($rapport) ? 'Rapport réalisé par ('.$this->afficher_employe_par_cin($rapport[0])->prenom.' '.$this->afficher_employe_par_cin($rapport[0])->nom.')' : '',
                    "date"    => ($rapport) ? $rapport[1] : ''  
                )
            );
        }

        
          //-----------------------------------------------------------------------------------------------------//
         //                               ######### CONTACT ########                                               //                     
        //-----------------------------------------------------------------------------------------------------//

        public function ajouter_message($emetteur,$recepteur,$message){
            $db = $this->Connexion_DB();
            $insert = $db->prepare('insert into message (emetteur,recepteur,message) values (?,?,?) ');
            $success = $insert->execute(array($emetteur,$recepteur,$message));
            if($success){
                $this->ajouter_notification("employe",$recepteur,$this->afficher_employe_par_cin($emetteur)->prenom.' '.$this->afficher_employe_par_cin($emetteur)->nom." vous a envoyé un message","fa fa-comment-o text-info");
            }
        }

        public function afficher_derniere_message($cin){
            $db = $this->Connexion_DB();
            $select = $db->prepare('select * from message where (emetteur = ? or recepteur = ?) and date_message = (select Max(date_message) from message where emetteur = ? or recepteur = ? ) ');
            $select->execute(array($cin,$cin,$cin,$cin));
            $row = $select->fetch();
            return new Contact($row['id_message_'],$row['emetteur'],$row['recepteur'],$row['message'],$row['date_message']);
        }

        public function afficher_message($emetteur,$recepteur){
            $db = $this->Connexion_DB();
            $select = $db->prepare('select * from message where (emetteur = ? and recepteur = ?) or (emetteur = ? and recepteur = ?) ');
            $select->execute(array($emetteur,$recepteur,$recepteur,$emetteur));
            $liste = [];
            while($row = $select->fetch()){
                $liste[] = new Contact($row['id_message_'],$row['emetteur'],$row['recepteur'],$row['message'],$row['date_message']); 
            }
            return $liste;
        }

          //-----------------------------------------------------------------------------------------------------//
         //                               ######### NOTIFICATION ########                                       //                     
        //-----------------------------------------------------------------------------------------------------//

        public function ajouter_notification($type,$cin,$message,$icon){
            $db = $this->Connexion_DB();
            $insert = $db->prepare("insert into notification (type_notif,cin_employe,message_notif,icon_notif) values (?,?,?,?)");
            $insert->execute(array($type,$cin,$message,$icon));
        }

        public function afficher_notification_admin(){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select * from notification where type_notif = 'admin' ORDER BY id_notif DESC ");
            $select->execute();
            $liste = [];
            while($row = $select->fetch()){
                $liste[] = new Notification($row['id_notif'],$row['type_notif'],$row['cin_employe'],$row['message_notif'],$row['icon_notif'],$row['date_notif']);
            }
            return $liste;
        }

        public function afficher_notification_employe(){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select * from notification where type_notif = 'employe' and cin_employe is null ORDER BY id_notif DESC ");
            $select->execute();
            $liste = [];
            while($row = $select->fetch()){
                $liste[] = new Notification($row['id_notif'],$row['type_notif'],$row['cin_employe'],$row['message_notif'],$row['icon_notif'],$row['date_notif']);
            }
            return $liste;
        }

        public function afficher_notification_employe_par_cin($cin){
            $db = $this->Connexion_DB();
            $select = $db->prepare("select * from notification where cin_employe = ? ORDER BY id_notif DESC ");
            $select->execute(array($cin));
            $liste = [];
            while($row = $select->fetch()){
                $liste[] = new Notification($row['id_notif'],$row['type_notif'],$row['cin_employe'],$row['message_notif'],$row['icon_notif'],$row['date_notif']);
            }
            return $liste;
        }

        public function supprimer_notification_admin(){
            $db = $this->Connexion_DB();
            $delete = $db->prepare("delete from notification where type_notif = 'admin' ");
            $delete->execute();
        }

    }
?>