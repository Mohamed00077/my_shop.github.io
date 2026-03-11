<?php

require("../config/db_connexion.php");
  include "../classes/login_class.php";
  include "../classes/login_controller_class.php";

if(isset($_POST['register'])){

     $email = $_POST["email"];
     $password = $_POST["password"];


     //instancier SignupController class
   
        $login = new LoginController($email,$password);

        $login->loginUser();

        hearder("location: ../vue_myshop/index.php?error=none");
}



