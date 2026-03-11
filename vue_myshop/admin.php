
 <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once '../classes/class.php';

//On recupère le mot passé dans la barre de recherche 
$keyword = $_GET['search'] ?? ''; 

$view = $_GET['view'] ?? 'produits';
$keyword = $_GET['search'] ?? '';
$isSearching = !empty(trim($keyword));
//Pour plus de sécurité rédirection des utilsateur non admin sur index.php
// if ($_SESSION['role'] !== 'admin') {
//     header('Location: index.php'); 
//     exit();
// }

require_once('../traitement_myshop/traitement_produit.php'); 
require_once('../traitement_myshop/traitement_users.php');

$testSupprimer = new supprimerProduit();
$testSupprimer->supprimer($connexion);

$testmodifier = new modiferProduit();
$testmodifier->modifier($connexion);

$testEdit = new modiferUser();
$testEdit-> modifierUser($connexion);

$testSuppUser = new supprimerUser();
$testSuppUser ->supprimerUser($connexion);

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../myshop_CSS/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="script.js" defer></script>

</head>
<body>
    <div class="min-h-screen bg-gray-100 flex">
  <!-- Sidebar : Tableau de bord avec liste des actions de l'administrateur -->
  <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col">
    
    <div class="p-6 font-bold text-xl border-b border-slate-800">
      <img src="../Images/logo.png" alt="logo">
    </div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="#" class="block p-3 bg-orange-500 rounded-lg">Tableau de bord</a>

<nav class="flex-1 p-4 space-y-2">
  <!-- Lien pour voir les produits -->
  <a href="admin.php?view=produits" class="block p-3 hover:bg-slate-800 rounded-lg">📦See products</a>
  <a href="AjoutProduit.php" class="block p-3 hover:bg-slate-800 rounded-lg">📦Add products</a>
  <a href="modifierProduit.php" class="block p-3 hover:bg-slate-800 rounded-lg">📦Edit products</a>
  <a href="supprimerProduit.php" class="block p-3 hover:bg-slate-800 rounded-lg">📦Delete products</a>
  
  <!-- Lien pour voir les utilisateurs -->
  <a href="admin.php?view=users" class="block p-3 hover:bg-slate-800 rounded-lg">👥 See user</a>
  <a href="EditUser.php" class="block p-3 hover:bg-slate-800 rounded-lg">👥Edit user</a>
  <a href="DeleteUser.php" class="block p-3 hover:bg-slate-800 rounded-lg">👥Delete user</a>
</nav>

    </nav>
  </aside>
<!-- /***************************************************** */ -->

  <main class="flex-1 flex flex-col">
    <!-- Header -->
    <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8">
         <div class="recherche">
            <i class="fa-solid fa-magnifying-glass"></i>
           
 <form method="GET" action="admin.php">
    <input type="hidden" name="view" value="<?= htmlspecialchars($view) ?>">

    <input type="text" name="search" placeholder="Rechercher..." 
           value="<?= htmlspecialchars($keyword ?? '') ?>">
    <button type="submit">Rechercher</button>
</form>
        </div>
        <a href="/logout.php" class="btn_seDeconnecte" name="deconnecte">
         Se deconnecté
        </a> 
            
<div class="flex items-center space-x-4">
<span class="text-sm text-gray-500">
    <?php 
        $adminManager = new AfficherAdmin();
        echo $adminManager->getConnectedAdminName();
        
    ?>
</span>

   
    <div class="w-8 h-8 rounded-full bg-orange-100 border border-orange-200"></div>
</div>

    </header>

    <!-- Dashboard Grid -->
    <section class="p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Card 1 -->
      <!-- <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Ventes Totales</p>
        <h3 class="text-2xl font-bold mt-1">12 450 €</h3>
        <span class="text-green-500 text-xs font-medium">↑ +12% ce mois</span>
      </div> -->
       <!-- Card 2  -->
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Totales users</p>
        <h3 class="text-2xl font-bold mt-1">
         <?php $totalUser = new AffichTotalUser();
          echo $totalUser->AfficheTotalUsers();?>
          </h3>
        <span class="text-orange-500 text-xs font-medium"></span>
      </div>

       <!-- Card 3  -->
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Totales Produits</p>
        <h3 class="text-2xl font-bold mt-1">
           <?php $totalUser = new AffichTotalProduit();
          echo $totalUser->AfficheTotal();?>
          </h3>
        <span class="text-green-500 text-xs font-medium">↑ +4%</span>
      </div>
    </section> 

     <!-- Table Section  -->
    <section class="px-8 pb-8">
      <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-left" id="tabProduit">
          <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
           <tr>
              <?php if (($_GET['view'] ?? 'produits') === 'produits'): ?>
                <th class="px-6 py-4">ID</th>
                <th class="px-6 py-4">Produit</th>
                <th class="px-6 py-2">Prix</th>
                <th class="px-6 py-4">Catégorie</th>
                <th class="px-6 py-4">Description</th>
                <th class="px-6 py-4">Image</th>
                <th class="px-6 py-4">date creation</th>
              <?php else: ?>
                <th class="px-6 py-4">ID</th>
                <th class="px-6 py-4">Username</th>
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4">Rôle</th>
                <th class="px-6 py-4">date creation</th>
             <?php endif; ?>
           </tr>
         </thead>
  



  <tbody class="divide-y divide-gray-100">
      <?php 
    if ($view === 'produits') {
        // la class Produit est instantié si une recherche est effectuée
        if ($isSearching) {
            $productManager = new SearchProduct();
            $products = $productManager->getProducts($keyword);

            if (!empty($products)) {
                foreach ($products as $p): ?>
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-6 py-4"><?= $p['id'] ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900"><?= htmlspecialchars($p['name']) ?></td>
                        <td class="px-6 py-4"><span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs"><?= $p['price'] ?> €</span></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($p['category'] ?? 'N/A') ?></td>
                        <td class="px-6 py-4 text-xs"><?= htmlspecialchars(substr($p['description'], 0, 50)) ?>...</td>
                        <td class="px-6 py-4"><img src="../imgAffichageindex/<?= $p['Image'] ?? 'default.jpg' ?>" class="w-10 h-10 object-cover"></td>
                        <td class="px-6 py-4 text-xs"><?= $p['date_creation'] ?></td>
                    </tr>
                <?php endforeach;
            } else {
                echo "<tr><td colspan='7' class='p-10 text-center'>Aucun produit trouvé pour '$keyword'</td></tr>";
            }
        } 
        // sinon on affiche les produits par defaut
        else {
            $testAffichage = new AffichageProduitAjouter();
            $testAffichage->AffichageNouveauProduit($connexion); 
        }
    } 




    //Ou alors on affiche la liste des utilisateur 
    elseif ($view === 'users') {
    if ($isSearching) {
        $userManager = new SearchUsers();
        $users = $userManager->getUsers($keyword);

        if (!empty($users)) {
            foreach ($users as $u): ?>
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-6 py-4"><?= $u['id'] ??'' ?></td>
                    <td class="px-6 py-4 font-medium text-gray-900"><?= htmlspecialchars($u['username']??'' )?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($u['email']?? '') ?></td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">
                            <?= htmlspecialchars($u['role']?? 'user') ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs"><?= $u['created_at']??'' ?></td>
                </tr>
            <?php endforeach;
        } else {
            echo "<tr><td colspan='5' class='p-10 text-center'>Aucun utilisateur trouvé pour '$keyword'</td></tr>";
        }
    } 
    else {
        $testAjout = new AfficherUser();
        $testAjout->AfficherUser($connexion);
    }
}

    ?>
</tbody>
</table>

<!-- /************************************************************************************ */ -->
</div>
      </div>
    </section> 
  </main>
</div>

    <footer>

    </footer>
</body>
</html>

    <title>Admin.php</title>
</head>
<body>
  <header>

  </header>
  <main>

  </main>
  <footer>
    
  </footer>
</body>
</html>

