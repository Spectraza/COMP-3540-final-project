<?php

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByUsername($username)
    {
        $sql = "
            SELECT users.*, members.member_id
            FROM users
            LEFT JOIN members ON users.user_id = members.user_id
            WHERE username = ?
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePassword($userID, $newPasswordHash)
    {
        $sql = "UPDATE users SET password_hash = ? WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$newPasswordHash, $userID]);
    }

    //register
    public function createUser($username, $passwordHash, $role){
        $sql = "INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$username, $passwordHash, $role]);
    }

    //get nonMemberUsers
    public function getNonMemberUsers(){
        $sql = "SELECT users.user_id, users.username 
                FROM users
                LEFT JOIN members ON users.user_id = members.user_id
                    WHERE members.member_id IS NULL AND users.role != 'admin";
                    
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // public function createMember($userID,$firstName,$lastName,$email,$gamertag,$gamingPlatform,$favoriteGame,$program){
    //         $sql = "INSERT INTO members (user_id, first_name,last_name, email, gamertag, gaming_platform, favorite_game, program) 
    //         VALUES (?,?,?,?,?,?,?,?)";
    //         $stmt = $this->db->prepare($sql);

    //         if($stmt->execute([$userID,$firstName,$lastName,$email,$gamertag,$gamingPlatform,$favoriteGame,$program])){
    //             return $this->db->lastInsertId();
    //     }
    //     return false;
    // }
}