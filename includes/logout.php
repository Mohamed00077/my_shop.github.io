  <?php

    require_once ('config/connexion.php');
    
    session_unset();

    session_destroy();

    header('Location:../vue_myshop/signin.php');
    
    exit();

