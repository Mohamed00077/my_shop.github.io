<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); 

session_start();


require_once('../config/connexion.php');
// include_once('../classes/User.php');
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $email = $_POST['email'] ?? '';
//     $password = $_POST['password'] ?? '';

//     // recherche l'utilsateur grace à son mail
//     $db = new DbConnect();
//     $stmt = $db->connect()->prepare("SELECT * FROM users WHERE email = ?");
//     $stmt->execute([$email]);
//     $user = $stmt->fetch(PDO::FETCH_ASSOC);

//     $password_correct = $user && password_verify($password, $user['password']);

//     if ($password_correct) {
//         // on enregistre les informations dans une session
//         $_SESSION['user_id'] = $user['id'];
//         $_SESSION['admin_name'] = $user['username']; 
//         $_SESSION['role'] = $user['role'];

      

//         header('Location: admin.php');
//         exit();
//     } else {
//         header('Location: index.php');
//     }
// }

                        include_once('../classes/User.php');

                        
                        try {
                        if(isset($_POST['login'])){
                                          

                              $email = trim(htmlspecialchars($_POST['email']));

                              $password = trim(htmlspecialchars($_POST['password']));

                              $user = new User;

                              $user->userLogin($email,$password);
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
    <title>SIGNIN</title>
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
                        <img src="../pkangor_img/shop2.png" class ="image-fluid" alt="">
                    </div>
                    <div class="col-lg-7 text-center py-5">
                        <h1 class ="animate__animated animate__heartBeat animate__infinite">Connectez-vous</h1>
                         
                        <?php
                        include_once('../classes/User.php');

                        
                    


                          if(isset($_POST['login'])){
                            try {
                                $email = trim(htmlspecialchars($_POST['email']));
                                $password = trim(htmlspecialchars($_POST['password']));

                                $user = new User();
                                 
                                if($user->userLogin($email, $password)) {
                                
                                header('Location: admin.php');
                                 exit();
                                    }
                            } catch (Exception $e) {
                                echo '<div class="alert alert-danger">' . $e->getMessage() . '</div>';
                            }
}
?>
                        <form action="" method="POST">
                            <div class="form-row py-3 pt-5" >
                                 <div class="offset-1 col-lg-10">
                                    <input type="email" class="inp px-3" placeholder="Entrer votre email" name="email">
                                </div>
                            </div>
                            <div class="form-row py-3" >
                                 <div class="offset-1 col-lg-10">
                                    <input type="password" class="inp px-3" placeholder="Entrer votre mot de passe" name="password">
                                 </div>
                            </div>
                            <div class="form-row py-3">
                                 <div class="offset-1 col-lg-10">
                                    <button class ="btn1" name="login">Signin</button>
                                 </div>
                            </div>
                        </form>
                        <p class ="ins">Vous avez n'avez pas de compte? <a href="signup.php">Inscrivez-vous</a></p>
                    </div>                   
              </div>
          </div>
    </section>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>   
</body>
</html>