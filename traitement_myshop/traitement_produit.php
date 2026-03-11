<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../config/connexion.php';


try {
    $connexion = new PDO("mysql:host=localhost;dbname=my_shop", "root", "Pyr@mid3");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e) {
    die("connexion failed : " . $e->getMessage());
}

//**************************CLass pour ajouter de nouveau produit dans la base de donnée */
class AjouterProduitBd {
   public function Ajouter($db){
    // On vérifie que le formulaire est soumis 
    if(isset($_POST['Ajouter'])){
        try {
            $nameProducts = $_POST['name'];
            $price = $_POST['price'];
            $categorie = $_POST['categorie'];
            $description = $_POST['description'];
            $Image = $_POST['Image'];
            $date_creation = date("Y-m-d H:i:s");
            $requettePreparer = $db->prepare("INSERT INTO products(name, price, category, description, Image, date_creation) VALUES(:name, :price, :categorie, :description, :Image, :date_creation)");
            $requettePreparer->execute(array(
                "name"        => $nameProducts,
                "price"       => $price,
                "categorie" => $categorie,
                "description"=> $description,
                "Image"=> $Image,
                "date_creation"=>$date_creation
            ));

            header("Location: /vue_myshop/admin.php");
            exit();
        } catch(Exception $e) {
            // On affiche le message d'erreur dans le cas où l'insertion echoue
            die("Erreur d'insertion : " . $e->getMessage());
        }
    }
    else{
        // echo "impossible d'ajouter un champ vide !";
    }
}

}
$testAjout = new AjouterProduitBd();
$testAjout->Ajouter($connexion);
?>


<?php 

/************************************Class pour afficher l'élément ajouter dans la base de donnée sur la page myadmin */
class AffichageProduitAjouter {
    function AffichageNouveauProduit($db) {
        $reponse = $db->query("SELECT * FROM products ORDER BY id ASC");
        
        
        while ($produit = $reponse->fetch()): 
            //******************* */
            $id =$produit['id'] ??'';
            $nom = $produit['name'] ?? '';
            $prix = $produit['price'] ?? '0';
            $categorie = $produit['category'] ?? 'Non classé';
            $description =$produit['description']?? 'Aucune description';
            $Image =$produit['Image']?? 'Aucune Image';
            $date =$produit['date_creation']?? '';
        ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars((string)$id); ?></td>
                <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars((string)$nom); ?></td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                        <?php echo htmlspecialchars((string)$prix); ?> €
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars((string)$categorie); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars((string)$description); ?></td>
                <td class="px-6 py-4 text-gray-600"><img src="../imgAffichageindex/<?php echo htmlspecialchars((string)$Image); ?>" class="imgProduit" alt=""></td>
                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars((string)$date); ?></td>
            </tr>
        <?php endwhile; 
        $reponse->closeCursor();
    }
}

/*******************************************Afiicher produit sur la page d'accueil********************************* */
class AffichageProduitAjouterIndex {
    function AffichageNouveauProduitIndex($db) {
        $reponse = $db->query("SELECT * FROM products ORDER BY id ASC");
        
        
        while ($produit = $reponse->fetch()): 
            //******************* */
            $id =$produit['id'] ??'';
            $nom = $produit['name'] ?? '';
            $prix = $produit['price'] ?? '0';
            $categorie = $produit['category'] ?? 'Non classé';
            $description =$produit['description']?? 'Aucune description';
            $Image =$produit['Image']?? 'Aucune Image';
            $date =$produit['date_creation']?? '';
        ?>
            <div class="col">
                <div class="card">
                    <img src="../imgAffichageindex/<?php echo htmlspecialchars((string)$Image); ?>" class="card-img-top"  alt="">
                    <div class="card-body">
                         <h5 class="card-title"><?php echo htmlspecialchars((string)$nom); ?></h5>
                         <p class="card-text"><?php echo htmlspecialchars((string)$prix); ?>$</p>
                         <a href="#" class="btn bg-orange-500 ">Ajouter au panier</a>
                    </div>
                </div>
            </div>
        <?php endwhile; 
        $reponse->closeCursor();
    }
}
?>


<?php 
/******************************Class pour supprimer un produit sur la page et de la base de donnée  */
class supprimerProduit{
  public function supprimer($db){
    if(isset($_POST["supprimer"]) && !empty($_POST["id"])){
        $id = $_POST["id"];
        try {
            $requettePreparer = $db->prepare("DELETE FROM products WHERE id = ?");
            $requettePreparer->execute([$id]);

            header("Location: admin.php?success=1");
            exit(); 
        } catch(Exception $e) {
            die("Erreur de suppression : " . $e->getMessage());
        }
    }
}


}

/*************************************Modifier un produit************************************ */
class modiferProduit{
       public function modifier($db){
    // On vérifie que le formulaire est soumis 
    if(isset($_POST['modifier'])){
        try {
            $nameProducts = $_POST['name'];
            $price = $_POST['price'];
            $categorie = $_POST['categorie'];
            $description = $_POST['description'];
            $Image = $_POST['Image'];
            $id = $_POST["id"];
            $requettePreparer = $db->prepare("UPDATE products SET name = ?, price = ?, category = ?, description = ?, Image = ? WHERE id = ?");
            $requettePreparer->execute([$nameProducts, $price, $categorie, $description, $Image, $id]);


            header("Location: /vue_myshop/admin.php");
            exit();
        } catch(Exception $e) {
            // On affiche le message d'erreur dans le cas où l'insertion echoue
            die("Erreur d'insertion : " . $e->getMessage());
        }
    }
}
}

/*********************Afficher le nombre total de produit********************************* */
class AffichTotalProduit extends DbConnect { 
    public function AfficheTotal() {
        try {
            
            $db = $this->connect(); 
            $requette = $db->query("SELECT count(id) as total FROM products");
            $resultat = $requette->fetch(PDO::FETCH_ASSOC);
            
            return $resultat['total']; 
        }
        catch(Exception $e) {
            return "Erreur : " . $e->getMessage();
        }
    }
}



/***************************Nombre total de produit************** */




