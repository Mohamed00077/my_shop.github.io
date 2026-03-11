<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../config/connexion.php';


/*********************Rechercher un produit****************************** */

class SearchProduct extends DbConnect{


    
    public function getProducts($search = null, $orderBy = 'name', $direction = 'ASC') {
        $sql = "SELECT * FROM products";
        $params = [];

       
        if ($search) {
            $sql .= " WHERE name LIKE ?";
            $params[] = '%' . $search . '%';
        }

     
        $allowedColumns = ['name', 'price', 'id', 'category', 'description', 'Image', 'date_creation']; 
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';

        if (in_array($orderBy, $allowedColumns)) {
            $sql .= " ORDER BY $orderBy $direction";
        }

        $requete = $this->connect()->prepare($sql);
        $requete->execute($params);
        
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}



/**********************Rechercher un utilisateur *************************** */


class SearchUsers extends DbConnect {

    public function getUsers($query) {

        $sql = "SELECT * FROM users WHERE username LIKE ? OR email LIKE ?";

        $stmt = $this->connect()->prepare($sql);

        $stmt->execute(['%' . $query . '%', '%' . $query . '%']);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}



