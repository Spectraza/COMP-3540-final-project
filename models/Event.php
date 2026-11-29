<?php

class Event
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // CREATE: Admin creates a new event
    public function create($eventName, $gameTitle, $eventDate, $location, $maxPlayers)
    {
        $sql = "INSERT INTO events (event_name, game_title, event_date, location, max_players) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$eventName, $gameTitle, $eventDate, $location, $maxPlayers]);
    }

    // READ: Fetch all events + current player count + whether the current member joined
    public function getAllWithStatus($memberId = null)
    {
        $sql = "SELECT e.*, 
                       COUNT(r.registration_id) AS current_players,
                       MAX(CASE WHEN r.member_id = ? THEN 1 ELSE 0 END) AS is_joined
                FROM events e
                LEFT JOIN registrations r ON e.event_id = r.event_id
                GROUP BY e.event_id
                ORDER BY e.event_date ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$memberId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // JOIN: Member joins an event (checks max_players capacity first)
    public function joinEvent($eventId, $memberId)
    {
        $checkSql = "SELECT e.max_players, COUNT(r.registration_id) AS current_players
                     FROM events e
                     LEFT JOIN registrations r ON e.event_id = r.event_id
                     WHERE e.event_id = ?
                     GROUP BY e.event_id";
        $checkstmt = $this->db->prepare($checkSql);
        $checkstmt->execute([$eventId]);
        $event = $checkstmt->fetch(PDO::FETCH_ASSOC);

        if (!$event || $event['current_players'] >= $event['max_players']) {
            return false; // Event does not exist or is full
        }

        try {
            $sql = "INSERT INTO registrations (member_id, event_id) VALUES (?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$memberId, $eventId]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // LEAVE: Member leaves an event
    public function leaveEvent($eventId, $memberId)
    {
        $sql = "DELETE FROM registrations WHERE event_id = ? AND member_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$eventId, $memberId]);
    }

    // DELETE: Admin deletes an event
    public function delete($eventId)
    {
        try {
        $this->db->beginTransaction();

        // 1. Delete all member registrations tied to this event first
        $regStmt = $this->db->prepare("DELETE FROM registrations WHERE event_id = ?");
        $regStmt->execute([$eventId]);

        // 2. Delete the event itself
        $eventStmt = $this->db->prepare("DELETE FROM events WHERE event_id = ?");
        $eventStmt->execute([$eventId]);

        $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}