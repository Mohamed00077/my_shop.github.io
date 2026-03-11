<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include_once __DIR__ . "/../config/connexion.php";
$db = new DbConnect();
$connexion = $db->connect();

if(!isset($_SESSION['panier'])){
    $_SESSION['panier'] = array();
}

if(isset($_GET['del'])){
    $id = intval($_GET['del']);
    unset($_SESSION['panier'][$id]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceuil</title>
    <link rel="icon" type="image/png" href="/Images/logo.png">
    <link rel="stylesheet" href="/myshop_CSS/charles.css">
    <link rel="stylesheet" href="/myshop_CSS/panier.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <!-- Navigation --> 
<nav class="flex items-center justify-between p-6 bg-white shadow-sm">
  <div class="img">
     <img src="../Images/logo.png" alt="logo" style="width:15rem;">
  </div>
  <div class="hidden md:flex space-x-8 text-gray-600">
            <div class="recherche">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="input_recherche" id="input_recherche" placeholder="recherchez un produit">
            </div>
            <!-- <div class="filtre">
                <select name="filtre" id="filtre">
                    <option value="categorie">categorie</option>
                    <option value="#">#</option>
                    <option value="#">#</option>
                </select>
            </div>
        </div> -->
  </div>
  <div class="flex items-center space-x-4">
    <button onclick="window.location.href='../index.php';" class="p-2 text-orange-600 hover:bg-gray-100 rounded-full">Acceuil</button>
    <button onclick="window.location.href='/vue_myshop/signin.php';" class="btn-connexion">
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
<section>
<table>
    <thead>
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
<?php 
$total = 0;
$ids = array_keys($_SESSION['panier']);
if(empty($ids)){
    echo "<tr><td colspan='6'>Votre panier est vide</td></tr>";
} else {
    $req = $connexion->prepare("SELECT * FROM products WHERE id IN (" . implode(',', $ids) . ")");
    $req->execute();
    foreach($req->fetchAll(PDO::FETCH_ASSOC) as $product):
        $total += $product['price'] * $_SESSION['panier'][$product['id']];
?>
    <tr>
        <td><img src="/Images/<?=$product['Image']; ?>" alt="<?=$product['name']; ?>"></td>
        <td><?=$product['name']; ?></td>
        <td><?=$product['price']; ?> €</td>
        <td><?=$_SESSION['panier'][$product['id']]; ?></td>
        <td><?=$product['price'] * $_SESSION['panier'][$product['id']]; ?> €</td>
        <td>
            <button onclick="window.location.href='/vue_myshop/panier.php?del=<?=$product['id']; ?>'" class="btn-supprimer">Supprimer</button>
        </td>
    </tr>
<?php 
    endforeach;
    echo "<tr><td colspan='6' class='total'>Total : $total €</td></tr>";
} 
?>
</tbody>
</table>

</section>
</body>
</html>