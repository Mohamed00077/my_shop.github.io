<?php

require("../config/db_connexion.php");
  include "../classes/signup_class.php";
  include "../classes/signup_controller_class.php";

if(isset($_POST['register'])){
    $username = $_POST["username"];
     $email = $_POST["email"];
     $password = $_POST["password"];
     $confirm_password = $_POST["confirm_password"];


     //instancier SignupController class
   
        $signup = new SignupController($username,$email,$password,$confirm_password);

        $signup->signupUser();

        hearder("location: ../vue_myshop/index.php?error=none");
}



