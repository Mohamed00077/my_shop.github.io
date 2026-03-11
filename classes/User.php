<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// session_start();

require_once('../config/connexion.php');

class User extends DbConnect 
{

    protected function checkIsRegistrationFormEmpty($username, $email, $password, $password_confirm)
    {

        if (!empty($username) && !empty($email) && !empty($password) && !empty($password_confirm)) {

            return true;

        } else {

            return false;
        }
    }

    protected function checkIsLoginFormEmpty($email, $password)
    {
        if (!empty($email) && !empty($password)) {

            return true;

        } else {

            return false;
        }
    }

    public function userRegistration($username, $email, $password, $password_confirm)
    {


        if ($this->checkIsRegistrationFormEmpty($username, $email, $password, $password_confirm)) {

            $errors = array();

            if (strlen($username) <= 2) {
                $errors["invalid-username"] = 'Please enter Username using 3 charaters atleast.';
            }

           
                if (!preg_match("/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/i", $email)) {
                    $errors["invalid-email"] = 'Invalid Entry for Email.ie- username@domain.com';
                }
            

            if ($password != '') {
                if ($password_confirm == '') {
                    $errors["confirm-password"] = 'Please confirm the password.';
                }
                if (strlen($password) < 6) {
                    $errors["min-length-password"] = 'The password should be 6 characters long.';
                }
                if ($password != $password_confirm) {
                    $errors["verification"] = 'Passwords do not match.';
                }
            }


            $sql = 'SELECT id FROM users WHERE email = ?';

            $requete = $this->connect()->prepare($sql);

            $requete->execute([$email]);

            $emails = $requete->fetchAll();

            if (count($emails) > 0) {

                $errors['email_exist'] = 'Email already exist';
            }


            if (count($errors) > 0) {

                foreach ($errors as $error) {

                    echo $error . '<br><br>';
                }
            } else {

                $hash_password = password_hash($password, PASSWORD_DEFAULT);

                $datetime = date("Y/m/d H:i:s");

                $sql = 'INSERT INTO users (username,email,password,created_at) VALUE (?,?,?,?)';

                $insert = $this->connect()->prepare($sql);

                $insert->execute([$username, $email, $hash_password, $datetime]);

                echo 'Registration successfully';

                header('Location: ../vue_myshop/dashboard.php');

                exit();
            }
        } else {

            echo 'Veuillez remplir tous les champs';
        }
        return $errors;
    }


























    public function userLogin($email, $password)
    {
       $errors = [];
   
        $sql = 'SELECT * FROM users where email = ? ';

        $conn = $this->connect()->prepare($sql);

        $conn->execute([$email]);

        $results = $conn->fetchAll();

        if (count($results) > 0) {

            foreach ($results as $result) {

                $hashed_password = $result['password'];

                if (password_verify($password, $hashed_password)) {

                    $_SESSION['user_id'] =  $result['id'];
                    $_SESSION['username'] = $result['username'];
                    $_SESSION['role'] = $result['role'] ??'user';


                    if ($result['role'] === 'admin') {

                        header('Location: ../vue_myshop/admin.php');
                    } else {
                        header('Location: ../vue_myshop/dashboard.php');
                    }

                    exit();
                } else {

                    echo "Invalid password or Invalid email";
                    $errors['invalid-email'] = "Invalid password or Invalid email";


                    header('Location: ../signin.php');

                    header('Location: ../vue_myshop/signin.php');

                }
            }
        } else {

            echo "Invalid password or Invalid email";
            $errors['invalid-password'] = "Invalid password or Invalid email";

            
            header('Location: ../signin.php');

            header('Location: ../vue_myshop/signin.php');

           
        }
    }


}


