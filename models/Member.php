<?php

class Member
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function createWithUser($username,$passwordHash, $role, $firstName,$lastName,$email,$gamertag,$gamingPlatform,$favoriteGame,$program){
    try {
        $this->db->beginTransaction();

        $userSQL = "INSERT INTO users(username, password_hash, role)
        VALUES
        (?, ?, ?)";
        $userstmt =$this->db->prepare($userSQL);
        $userstmt->execute([$username, $passwordHash, $role]);
        
        $newUserID = $this->db->lastInsertId();

            $memberSQL = "INSERT INTO members (user_id, first_name,last_name, email, gamertag, gaming_platform, favorite_game, program) 
            VALUES (?,?,?,?,?,?,?,?)";
            $memberstmt = $this->db->prepare($memberSQL);
            $memberstmt->execute([$newUserID,$firstName,$lastName,$email,$gamertag,$gamingPlatform,$favoriteGame,$program]);

            $this->db->commit();
            return true;

    } catch (Exception $e) {
        $this->db->rollBack();
        return false;
        }

        //     if($stmt->execute([$userID,$firstName,$lastName,$email,$gamertag,$gamingPlatform,$favoriteGame,$program])){
        //         return $this->db->lastInsertId();
        // }
        // return false;
    }

    //find member using their ID foreign key
    public function findByUserID($userID)
    {
        $sql = "
            SELECT *
            FROM members
            WHERE user_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userID]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllUsersWithMembers(){
        $sql = "SELECT users.user_id, users.username, users.role,
                members.member_id, members.first_name, members.last_name, members.email, members.gamertag, members.gaming_platform, members.favorite_game, members.program
                FROM users
                LEFT JOIN members ON users.user_id = members.user_id
                ORDER BY users.user_id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateUserAndMember($userID, $username, $role, $firstName, $lastName, $email, $gamertag, $gamingPlatform, $favoriteGame, $program)
    {
        try{
            $this->db->beginTransaction();

            $userSQL = "UPDATE users SET username = ?, role = ? WHERE user_id = ?";
            $userstmt = $this->db->prepare($userSQL);
            $userstmt->execute([$username, $role, $userID]);

            if($role === "member"){
                $checkSQL = "SELECT member_id FROM members WHERE user_id = ?";
                $checkstmt = $this->db->prepare($checkSQL);
                $checkstmt->execute([$userID]);

                if($checkstmt->fetch()){
                    $memberSQL = "UPDATE members
                                SET first_name = ?, last_name = ?, email = ?, gamertag = ?, gaming_platform = ?, favorite_game = ?, program = ?
                                WHERE user_id = ?";
                    $memberstmt = $this->db->prepare($memberSQL);
                    $memberstmt->execute([$firstName, $lastName, $email, $gamertag, $gamingPlatform, $favoriteGame, $program, $userID]);
            }else{
                $memberSQL = "INSERT INTO members (user_id, first_name, last_name, email, gamertag, gaming_platform, favorite_game, program) 
                            VALUES
                            (?, ?, ?, ?, ?, ?, ?, ?)";
                $memberstmt = $this->db->prepare($memberSQL);
                $memberstmt->execute([$userID, $firstName, $lastName, $email, $gamertag, $gamingPlatform, $favoriteGame, $program]);
            }
        }else{
            $delMemberSQL = "DELETE FROM members WHERE user_id = ?";
            $delMemberstmt = $this->db->prepare($delMemberSQL);
            $delMemberstmt->execute([$userID]);
        }

        $this->db->commit();
        return true;
        }catch(Exception $e){
            $this->db->rollBack();
            return false;
        }
    }

    public function deleteUserAndMember($userId)
    {
        try {
            $this->db->beginTransaction();

            $memberstmt = $this->db->prepare("DELETE FROM members WHERE user_id = ?");
            $memberstmt->execute([$userId]);

            $userstmt = $this->db->prepare("DELETE FROM users WHERE user_id = ?");
            $userstmt->execute([$userId]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}