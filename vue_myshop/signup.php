<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


 include_once ('../classes/User.php');
              
                     try {
                        if(isset($_POST['register'])){
                                          
                           $username = trim(htmlspecialchars($_POST['username']));

                           $email = trim(htmlspecialchars($_POST['email']));

                              $password = trim(htmlspecialchars($_POST['password']));

                              $password_confirm = trim(htmlspecialchars($_POST['password_confirm']));

                              $user = new User;

                              $user->userRegistration($username,$email,$password,$password_confirm);
                             
                        }
                        } catch (Exception $e) {

                        echo $e -> getMessage();                         
                      }

                     ?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGNUP</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="../myshop_CSS/pkangor.css">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <section class ="login py-5 bg-white">
          <div class="container">
              <div class="row g-0">
                    <div class="col-lg-5">
                        <img src="/pkangor_img/shop2.png" class ="image-fluid" alt="">
                    </div>
                    <div class="col-lg-7 text-center py-5">
                        <h1 class ="animate__animated animate__heartBeat animate__infinite">Inscrivez-vous</h1>
       

                        <form action="" method="POST">

                             <div class="form-row py-3 pt-5" >
                                 <div class="offset-1 col-lg-10">
                                    <input type="text" class="inp px-3 " placeholder="Entrer votre nom" name="username" value ="">
                                 </div>
                            </div>

                            <div class="form-row py-3 " >
                                 <div class="offset-1 col-lg-10">
                                    <input type="email" class="inp px-3" placeholder="Entrer votre email" name="email">
                                 </div>
                            </div>

                            <div class="form-row py-3" >
                                 <div class="offset-1 col-lg-10">
                                    <input type="password" class="inp px-3" placeholder="Entrer votre mot de passe" name="password">
                                 </div>
                            </div>

                              <div class="form-row py-3" >
                                 <div class="offset-1 col-lg-10">
                                    <input type="password" class="inp px-3" placeholder="Confirmer votre mot de passe" name="password_confirm">
                                 </div>
                            </div>

                            <div class="form-row py-3">
                                 <div class="offset-1 col-lg-10">
                                    <button class ="btn1" name="register">Signup</button>
                                 </div>
                            </div>
                        
                        </form>
                        <p class ="ins">Vous avez déja un compte? <a href="signin.php">Connectez-vous</a></p>
                    </div>                   
              </div>
          </div>
    </section>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>   
</body>
</html>