<?php

class MemberController
{
    public function index()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
            header("Location:index.php?url=login");
            exit;
        }

        // $userModel = new User();
        // $nonMemberUsers = $userModel->getNonMemberUsers();

        $memberModel = new Member();
        $allAccounts = $memberModel->getAllUsersWithMembers();

        require_once '../views/member.php';
    }

    
    public function create(){
        // var_dump($_POST);
        // exit;
        if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin"){
            header("Location: index.php?url=dashboard");
            exit;
        }

            $username = trim($_POST["username"] ?? "");
            $password = trim($_POST["password"] ??"");
            $role = trim($_POST["role"] ?? "user");

            //check account fields are filled
            if(empty($username) || empty($password) || empty($role)){
                $_SESSION["error"] = "Username, Password, and Role are required.";
                header("Location: index.php?url=members");
                exit;
            }

            //check if username is already taken
            $userModel = new User();
            if($userModel->findByUsername($username)){
                $_SESSION["error"] = "Username is already taken.";
                header("Location: index.php?url=members");
                exit;
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            //if the role is admin only create a user account
            if($role === 'admin'){
                if($userModel->createUser($username, $passwordHash, 'admin')){
                    $_SESSION['success'] = 'Admin account created successfully!';
            }else{
                $_SESSION['error'] = 'Failed to create Admin account';
            }
            header('Location: index.php?url=members');
            exit;
            }

            //otherwise validate and create both user and member
            $firstName = trim($_POST["first_name"] ?? "");
            $lastName = trim($_POST["last_name"] ??"");
            $email = trim($_POST["email"] ??"");
            $gamertag = trim($_POST["gamertag"] ??"");
            $gamingPlatform = trim($_POST["gaming_platform"] ??"");
            $favoriteGame = trim($_POST["favorite_game"] ??"");
            $program = trim($_POST["program"] ??"");
            
            if(empty($firstName) || empty($lastName) || empty($email) || empty($gamertag) || empty($gamingPlatform) || empty($favoriteGame) || empty($program)){
                $_SESSION['error'] = "All fields are required for regular users.";
                header("Location: index.php?url=members");
                exit;
            }

            $memberModel = new Member();
            if($memberModel->createWithUser($username,$passwordHash,'member',$firstName,$lastName,$email,$gamertag,$gamingPlatform,$favoriteGame,$program)){
                $_SESSION["success"] = "User and Member profile created successfully";
            }else{
                $_SESSION["error"] = "Failed to create user and member profile";
            }

            header("Location: index.php?url=members");
            exit;
    }

    public function update(){
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header("Location: index.php?url=dashboard");
        exit;
    }

        $userID   = trim($_POST['user_id'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $role     = trim($_POST['role'] ?? 'member');

        if (empty($userID) || empty($username) || empty($role)) {
            $_SESSION['error'] = "User ID, Username, and Role are required.";
            header("Location: index.php?url=members");
            exit;
        }

        $firstName      = trim($_POST['first_name'] ?? '');
        $lastName       = trim($_POST['last_name'] ?? '');
        $email          = trim($_POST['email'] ?? '');
        $gamertag       = trim($_POST['gamertag'] ?? '');
        $gamingPlatform = trim($_POST['gaming_platform'] ?? '');
        $favoriteGame   = trim($_POST['favorite_game'] ?? '');
        $program        = trim($_POST['program'] ?? '');

        if ($role === 'member' && (empty($firstName) || empty($lastName) || empty($email) || empty($gamertag) || empty($gamingPlatform) || empty($favoriteGame) || empty($program))) {
            $_SESSION['error'] = "All member fields are required when role is Member.";
            header("Location: index.php?url=members");
            exit;
        }

        $memberModel = new Member();
        if ($memberModel->updateUserAndMember($userID, $username, $role, $firstName, $lastName, $email, $gamertag, $gamingPlatform, $favoriteGame, $program)) {
            $_SESSION['success'] = "Account updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update account.";
        }

        header("Location: index.php?url=members");
        exit;
        }

    public function delete(){
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?url=dashboard");
            exit;
        }

        $userId = trim($_POST['user_id'] ?? '');

        // Prevent admin from accidentally deleting their own active account
        if ($userId == $_SESSION['user_id']) {
            $_SESSION['error'] = "You cannot delete your own logged-in admin account.";
            header("Location: index.php?url=members");
            exit;
        }

        $memberModel = new Member();
        if ($memberModel->deleteUserAndMember($userId)) {
            $_SESSION['success'] = "User and Member deleted successfully!";
        } else {
            $_SESSION['error'] = "Failed to delete account.";
        }

        header("Location: index.php?url=members");
        exit;
    }
        
}