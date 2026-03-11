<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../config/connexion.php');


/**************************Afficher tout les utilisateur ***************************/
class AfficherUser extends DbConnect {
    function AfficherUser($db) {
        $reponse = $db->query("SELECT * FROM users ORDER BY id DESC");
        
        
        while ($userAll = $reponse->fetch()): 
            //******************* */
            $id =$userAll['id'] ??'';
            $name = $userAll['username'] ?? '';
            $email = $userAll['email'] ?? '0';
            $statut = $userAll['role'] ?? 'user';
            $date = $userAll['created_at']?? '';
        ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars((string)$id); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars((string)$name); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars((string)$email); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars((string)$statut); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars((string)$date); ?></td>
            </tr>
        <?php endwhile; 
        $reponse->closeCursor();
    }
}


/********************Afficher Nom administrateur**************************** */
class AfficherAdmin extends DbConnect {
     public function getConnectedAdminName() {
    return htmlspecialchars($_SESSION['admin_name'] ?? '');
}
}
/*****************************NonAdmin ***********************************************/







/*************************Modifier un utilisateur************************************ */



class modiferUser extends DbConnect {
 public function modifierUser($db){
    if(isset($_POST['Edit']) && isset($_POST['id']) && isset($_POST['username'])){
        try {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
            $statut = $_POST['statut'];
            $id = $_POST["id"];

            $requettePreparer = $db->prepare("UPDATE users SET username = ?, email = ?, password = ?, role = ? WHERE id = ?");
            $requettePreparer->execute([$username, $email, $password, $statut, $id]);

            header("Location: /vue_myshop/admin.php");
            exit();
        } catch(Exception $e) {
            die("Erreur de modification : " . $e->getMessage());
        }
    }
}

}





/******************************Supprimer Utilisateur************************************* */


class supprimerUser extends DbConnect {
  public function supprimerUser($db){
    if(isset($_POST["Delete"]) && !empty($_POST["id"])){
        $id = $_POST["id"];
        try {
            $requettePreparer = $db->prepare("DELETE FROM users WHERE id = ?");
            $requettePreparer->execute([$id]);

            header("Location: admin.php?success=1");
            exit(); 
        } catch(Exception $e) {
            die("Erreur de suppression : " . $e->getMessage());
        }
    }
}


}



/*****************************Afficher total User */


class AffichTotalUser extends DbConnect { 
    public function AfficheTotalUsers() {
        try {
            
            $db = $this->connect(); 
            $requette = $db->query("SELECT count(id) as total FROM users");
            $resultat = $requette->fetch(PDO::FETCH_ASSOC);
            
            return $resultat['total']; 
        }
        catch(Exception $e) {
            return "Erreur : " . $e->getMessage();
        }
    }
}
?>



 