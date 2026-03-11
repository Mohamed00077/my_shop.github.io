<?php
include_once __DIR__ . "/../config/connexion.php";
$db = new DbConnect();
$connexion = $db->connect();

if(!isset($_SESSION)){
    session_start();
}
if(!isset($_SESSION['panier'])){
    $_SESSION['panier'] = array();
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    $req = $connexion->prepare("SELECT * FROM products WHERE id = :id");
    $req->bindParam(':id', $id, PDO::PARAM_INT);
    $req->execute();

    $produit = $req->fetch();

    if(empty($produit)){
        echo "Produit non trouvé";
        exit();
    }

    if(isset($_SESSION['panier'][$id])){
        $_SESSION['panier'][$id]++;
    } else {
        $_SESSION['panier'][$id] = 1;
    }
    header('Location: /vue_myshop/dashboard.php');
}



?>