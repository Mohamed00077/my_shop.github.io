<?php 

require_once('../traitement_myshop/traitement_users.php');
session_start();


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="icon" type="image/png" href="/Images/logo.png">
    <link rel="stylesheet" href="/myshop_CSS/dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .btn-panier {
    position: relative;
    background-color: white;
    color: #ff5722;
    padding: 8px 16px;
    cursor: pointer;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-panier:hover {
    background-color: #f4f4f4;
    transition: all 0.3s ease;
}

.panier-count {
    background-color: orangered;
    color: white;
    font-size: 0.8rem;
    font-weight: bold;
    border-radius: 50%;
    padding: 4px 8px;
    position: absolute;
    top: -5px;
    right: -5px;
}

    </style>
</head>
<body>

    <!-- Navigation --> 
<nav class="flex items-center justify-between p-6 bg-white shadow-sm">
  <div class="img">
    <img src="../Images/logo.png" alt="logo">
  </div>
  <div class="hidden md:flex space-x-8 text-gray-600">
            <div class="recherche">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="input_recherche" id="input_recherche" placeholder="recherchez un produit">
            <!-- </div> -->
            <!-- <div class="filtre">
                <select name="filtre" id="filtre">
                    <option value="categorie">categorie</option>
                    <option value="#">#</option>
                    <option value="#">#</option>
                </select>
            </div> -->
        <!-- </div> -->
  </div>
    <div class="flex items-center space-x-4">
    <button onclick="window.location.href='/vue_myshop/panier.php';" class="btn-panier">
    Panier
    <span class="panier-count">
    <?php echo isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0; ?>
</span>
  </button>
    <button onclick="window.location.href='/vue_myshop/index.php';" class="p-2 text-orange-600 hover:bg-gray-100 rounded-full">
    <?php  
    if (isset($_SESSION['username'])){
        echo "Bienvenue, " . $_SESSION['username'];
    } else {
        echo "Connexion";
    }
    ?>
    </button>


    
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
    include_once __DIR__ . "/../config/connexion.php";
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

</nav>
</footer>
</body>
</html>