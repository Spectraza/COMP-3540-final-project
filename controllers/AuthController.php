<?php

class AuthController
{
    public function showLogin()
    {
        require '../views/login.php';
    }

    public function authenticate()
    {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $userModel = new User();

        $user = $userModel->findByUsername($username);

        if(
            $user &&
            password_verify(
                $password,
                $user['password_hash']
            )
        )
        {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['member_id'] = $user['member_id'] ?? null;

            header("Location: index.php?url=dashboard");
            exit;
        }

        $_SESSION['error'] = "Invalid Username or Password";
        header("Location: index.php?url=login");
        exit;
    }

    // public function showRegister(){
    //     require '../views/register.php';
    // }

    // public function register(){
    //     if(!isset($_SESSION['user_id']) || $_SESSION['role'] !=='admin'){
    //         header("Location: index.php?url=login");
    //         exit;
    //     }

    //     $username = trim($_POST["username"] ?? '');
    //     $password = trim($_POST["password"] ?? '');
    //     $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    //     $role = trim($_POST['role'] ??'user');

    //     header("Location: index.php?url=dashboard");
    //     exit;
    //     // $pdo = Database::getInstance();

    //     // try{
    //     //     $sql = "INSERT INTO users(username, password_hash)
    //     //     VALUES
    //     //     (?, ?)";
    //     //     $stmt = $pdo->prepare($sql);
    //     //     $stmt->execute([$username,$passwordHash]);
    //     //     header("Location: index.php?url=login");}
    //     // catch(PDOException $e){
    //     //     echo "Error: Username may already be taken.";
    //     // }
    // }

    public function logout()
    {
        session_unset();

        session_destroy();

        header("Location:index.php?url=login");
        exit;
    }
}