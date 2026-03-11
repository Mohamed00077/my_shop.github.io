
<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once('traitement_myshop/traitement_produit.php');

require_once 'classes/class.php';
$keyword = $_GET['search'] ?? ''; 

$view = $_GET['view'] ?? 'produits';
$keyword = $_GET['search'] ?? '';
$isSearching = !empty(trim($keyword));




?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceuil</title>
    <link rel="icon" type="image/png" href="/Images/logo.png">
    <link rel="stylesheet" href="/myshop_CSS/charles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <!-- Navigation --> 
<nav class="flex items-center justify-between p-6 bg-white shadow-sm">
  <div class="img">
     <img src="../Images/logo.png" alt="logo">
  </div>
  <div class="hidden md:flex space-x-8 text-gray-600 rech">
            <div class="recherche">
                <i class="fa-solid fa-magnifying-glass"></i>
    <form method="GET" action="index.php">
        <input type="text" name="search" placeholder="Rechercher un produit..." 
           value="<?= htmlspecialchars($keyword ?? '')?>">
    <!-- <button type="submit">🔍</button> -->
    </form>
            </div>
            <!-- <div class="filtre">
                <select name="filtre" id="filtre">
                    <option value="categorie">categorie</option>
                    <option value="#">#</option>
                    <option value="#">#</option>
                </select>
            </div> -->
  </div>
  <div class="flex items-center space-x-4">

    <button onclick="window.location.href='/vue_myshop/panier.php';" class="p-2 text-orange-600 hover:bg-gray-100 rounded-full">Panier</button>

    <button onclick="window.location.href='/vue_myshop/panier.php';" class="p-2  text-orange-600 hover:bg-gray-100 rounded-full">🛒</button>

    <button onclick="window.location.href='/vue_myshop/signin.php';" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600">Connexion</button>
  </div>
</nav>


<main>
<!-- Presentation Section -->
<section class="relative bg-gray-50 py-20 px-6 text-center">
  <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 mb-4 collection">Nouvelle Collection</h1>
  <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">Découvrez nos produits exclusifs avec des réductions allant jusqu'à -50%.</p>
  <a href="#" class="inline-block bg-orange-500 text-white px-8 py-3 rounded-md font-medium hover:bg-orange-800">Acheter Maintenant</a>
</section>

<!-- Grille de Produits -->
  <h2 class="titre">Les produits incontournables</h2>
<section class="Affichageproduit">

    <?php 
   include_once 'config/connexion.php';

    $db = new DbConnect();
    $connexion= $db ->connect();
    $req = $connexion->prepare("SELECT * FROM products");
    $req->execute();
    while($row = $req->fetch(PDO::FETCH_ASSOC)){
    
    ?>
    <div class="col">
        <div class="card" style="width: 14rem;">
            <img src="../Images/<?=$row['Image']; ?>" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title"><?=$row['name']; ?></h5>
                <p class="card-text"><?=$row['price']; ?>$</p>
                <a href="ajouter_panier.php?id=<?=$row['id']; ?>" class="btn bg-orange-500 ">Ajouter au panier</a>
            </div>
        </div>
    </div>
    <?php } ?>

    <?php

     if ($view === 'produits') {
        // la class Produit est instantié si une recherche est effectuée
        if ($isSearching) {
            $productManager = new SearchProduct();
            $products = $productManager->getProducts($keyword);

            if (!empty($products)) {
                foreach ($products as $p): ?>
                    <div class="col">
                         <div class="card">
                            <img src="../imgAffichageindex/<?= $p['Image'] ?? 'default.jpg' ?>" class="card-img-top" >
                            <div class="card-body">
                                  <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                                  <p class="card-text"><?= $p['price'] ?>$</p>
                                   <a href="#" class="btn bg-orange-500 ">Ajouter au panier</a>
                            </div>  
                        </div>   
                    </div>            
                <?php endforeach;
            } else {
                echo "<tr><td colspan='7' class='p-10 text-center'>Aucun produit trouvé pour '$keyword'</td></tr>";
            }
        } 
        // sinon on affiche les produits par defaut
        else {
            $AfficheProduitIndex = new AffichageProduitAjouterIndex();
           $AfficheProduitIndex ->AffichageNouveauProduitIndex($connexion);
        }
    } 
    
    ?>
    

</section>
<section class="relative bg-gray-50 py-20 px-6 text-center">
  <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 mb-4 collection">Meilleurs Produits du Mois</h1>
  <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">Aventurez-vous sur nos differents offres.</p>
  <a href="/vue_myshop/voir.php" class="inline-block bg-orange-500 text-white px-8 py-3 rounded-md font-medium hover:bg-orange-800">Allez voir</a>
</section>
<section class="Basproduit">
    

</section>
</main>
<footer>
        <fieldset>
            <legend>Réseaux sociaux</legend>
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-twitter"></i></a>
        </fieldset>
        <fieldset>
            <form action="" method="post">

                <legend>Abonnez vous a nos Service</legend>

                <legend>Restons en contact</legend>

                <input type="email" name="email" id="email" placeholder="Entrez votre email">
                <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600">S'abonner</button>
            </form>
        </fieldset>
</footer>
</body>
