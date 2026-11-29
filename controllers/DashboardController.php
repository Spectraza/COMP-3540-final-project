<?php

class DashboardController
{
    public function index()
    {
        if (!isset($_SESSION['user_id']))
        {
            header("Location:index.php?url=login");
            exit;
        }

        // echo "<h1>Dashboard</h1>";

        // echo "<p>Welcome "
        //     . $_SESSION['username']
        //     . "</p>";

        // echo "<p>Role: "
        //     . $_SESSION['role']
        //     . "</p>";
        
        
        // echo "<a href='index.php?url=logout'>
        //         Logout
        //       </a>";
        $member = null;

        if($_SESSION['role'] !== 'admin'){
            $memberModel = new Member();
            $member = $memberModel->findByUserID($_SESSION['user_id']);
        }

        require_once '../views/dashboard.php';
    }

    public function changePassword()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'admin') {
            header("Location: index.php?url=dashboard");
            exit;
        }

        $currentPassword = trim($_POST['current_password'] ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirmPassword = trim($_POST['confirm_password'] ?? '');

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['error'] = "All password fields are required.";
            header("Location: index.php?url=dashboard");
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = "New passwords do not match.";
            header("Location: index.php?url=dashboard");
            exit;
        }

        $userModel = new User();
        $user = $userModel->findByUsername($_SESSION['username']);

        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            $_SESSION['error'] = "Current password is incorrect.";
            header("Location: index.php?url=dashboard");
            exit;
        }

        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        if ($userModel->updatePassword($_SESSION['user_id'], $newPasswordHash)) {
            $_SESSION['success'] = "Password updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update password.";
        }

        header("Location: index.php?url=dashboard");
        exit;
    }

    // public function createMember(){
    //     if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin"){
    //         header("Location: index.php?url=dashboard");
    //         exit;
    //     }

    //         $targetUserID = trim($_POST["user_id"] ?? "");
    //         $firstName = trim($_POST["first_name"] ?? "");
    //         $lastName = trim($_POST["last_name"] ??"");
    //         $email = trim($_POST["email"] ??"");
    //         $gamertag = trim($_POST["gamertag"] ??"");
    //         $gamingPlatform = trim($_POST["gaming_platform"] ??"");
    //         $favoriteGame = trim($_POST["favorite_game"] ??"");
    //         $program = trim($_POST["program"] ??"");
            
    //         if(empty($targetUserID) || empty($firstName) || empty($lastName) || empty($email) || empty($gamertag) || empty($gamingPlatform) || empty($favoriteGame) || empty($program)){
    //             $_SESSION['error'] = "All fields are required.";
    //             header("Location: index.php?url=dashboard");
    //             exit;
    //         }

    //         $memberModel = new Member();
    //         if($memberModel->create($targetUserID,$firstName,$lastName,$email,$gamertag,$gamingPlatform,$favoriteGame,$program)){
    //             $_SESSION["success"] = "Member profile created successfully";
    //         }else{
    //             $_SESSION["error"] = "Failed to create member profile";
    //         }

    //         header("Location: index.php?url=dashboard");
    //         exit;

    //         // $newMemberId = $memberModel->createMember($_SESSION["user_id"],
    //         // $firstName,
    //         // $lastName,
    //         // $email,
    //         // $gamertag,
    //         // $gamingPlatform,
    //         // $favoriteGame,
    //         // $program);

    //         // if($newMemberId){
    //         //     $_SESSION["member_id"] = $newMemberId;
    //         // }
    // }
        
}