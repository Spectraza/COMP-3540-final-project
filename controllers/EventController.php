<?php

class EventController
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?url=login");
            exit;
        }

        $memberId = null;
        if ($_SESSION['role'] !== 'admin') {
            $memberModel = new Member();
            $member = $memberModel->findByUserId($_SESSION['user_id']);
            $memberId = $member['member_id'] ?? null;
        }

        $eventModel = new Event();
        $events = $eventModel->getAllWithStatus($memberId);

        require_once '../views/events.php';
    }

    public function create()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?url=events");
            exit;
        }

        $eventName  = trim($_POST['event_name'] ?? '');
        $gameTitle  = trim($_POST['game_title'] ?? '');
        $eventDate  = trim($_POST['event_date'] ?? '');
        $location   = trim($_POST['location'] ?? '');
        $maxPlayers = (int)($_POST['max_players'] ?? 0);

        if (empty($eventName) || empty($gameTitle) || empty($eventDate) || empty($location) || $maxPlayers <= 0) {
            $_SESSION['error'] = "All event fields are required and max players must be at least 1.";
            header("Location: index.php?url=events");
            exit;
        }

        $eventModel = new Event();
        if ($eventModel->create($eventName, $gameTitle, $eventDate, $location, $maxPlayers)) {
            $_SESSION['success'] = "Event created successfully!";
        } else {
            $_SESSION['error'] = "Failed to create event.";
        }

        header("Location: index.php?url=events");
        exit;
    }

    public function join()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'admin') {
            header("Location: index.php?url=events");
            exit;
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $memberModel = new Member();
        $member = $memberModel->findByUserId($_SESSION['user_id']);

        if (!$member) {
            $_SESSION['error'] = "Only active members can join events.";
            header("Location: index.php?url=events");
            exit;
        }

        $eventModel = new Event();
        if ($eventModel->joinEvent($eventId, $member['member_id'])) {
            $_SESSION['success'] = "You have joined the event!";
        } else {
            $_SESSION['error'] = "Could not join event (it may be full or you already joined).";
        }

        header("Location: index.php?url=events");
        exit;
    }

    public function leave()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'admin') {
            header("Location: index.php?url=events");
            exit;
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $memberModel = new Member();
        $member = $memberModel->findByUserId($_SESSION['user_id']);

        if ($member) {
            $eventModel = new Event();
            if ($eventModel->leaveEvent($eventId, $member['member_id'])) {
                $_SESSION['success'] = "You have left the event.";
            }
        }

        header("Location: index.php?url=events");
        exit;
    }

    public function delete()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?url=events");
            exit;
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $eventModel = new Event();
        if ($eventModel->delete($eventId)) {
            $_SESSION['success'] = "Event deleted.";
        }

        header("Location: index.php?url=events");
        exit;
    }
}