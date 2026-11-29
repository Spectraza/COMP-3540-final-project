<!DOCTYPE html>
<html>
<head>
    <title>Club Events</title>
</head>
<body>
    <header>
        <h2>Club Events</h2>
        <nav>
            <a href="index.php?url=dashboard">Dashboard</a> | 
            <a href="index.php?url=events">Events</a> | 
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="index.php?url=members">Manage Users & Members</a> | 
            <?php endif; ?>
            <a href="index.php?url=logout">Logout</a>
        </nav>
    </header>

    <hr>

    <?php if (!empty($_SESSION['error'])): ?>
        <p style="color: red;"><?= htmlspecialchars($_SESSION['error']) ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
        <p style="color: green;"><?= htmlspecialchars($_SESSION['success']) ?></p>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- ADMIN ONLY: Create Event Form -->
    <?php if ($_SESSION['role'] === 'admin'): ?>
        <section>
            <h3>Create New Event</h3>
            <form method="POST" action="index.php?url=createEvent">
                <input type="text" name="event_name" placeholder="Event Name" required><br>
                <input type="text" name="game_title" placeholder="Game Title" required><br>
                <input type="datetime-local" name="event_date" required><br>
                <input type="text" name="location" placeholder="Location" required><br>
                <input type="number" name="max_players" placeholder="Max Players" min="1" required><br>
                <button type="submit">Create Event</button>
            </form>
        </section>
        <hr>
    <?php endif; ?>

    <!-- ALL USERS: Upcoming Events Table -->
    <section>
        <h3>Upcoming Events</h3>
        <?php if (empty($events)): ?>
            <p>No events scheduled yet.</p>
        <?php else: ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Game</th>
                        <th>Date & Time</th>
                        <th>Location</th>
                        <th>Players</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                        <?php $isFull = $event['current_players'] >= $event['max_players']; ?>
                        <tr>
                            <td><?= htmlspecialchars($event['event_name']) ?></td>
                            <td><?= htmlspecialchars($event['game_title']) ?></td>
                            <td><?= htmlspecialchars($event['event_date']) ?></td>
                            <td><?= htmlspecialchars($event['location']) ?></td>
                            <td><?= htmlspecialchars($event['current_players']) ?> / <?= htmlspecialchars($event['max_players']) ?></td>
                            <td>
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <form method="POST" action="index.php?url=deleteEvent" onsubmit="return confirm('Delete this event?');">
                                        <input type="hidden" name="event_id" value="<?= htmlspecialchars($event['event_id']) ?>">
                                        <button type="submit" style="color: red;">Delete</button>
                                    </form>
                                <?php elseif (!empty($memberId)): ?>
                                    <?php if ($event['is_joined']): ?>
                                        <form method="POST" action="index.php?url=leaveEvent">
                                            <input type="hidden" name="event_id" value="<?= htmlspecialchars($event['event_id']) ?>">
                                            <button type="submit">Leave Event</button>
                                        </form>
                                    <?php elseif ($isFull): ?>
                                        <span>Full</span>
                                    <?php else: ?>
                                        <form method="POST" action="index.php?url=joinEvent">
                                            <input type="hidden" name="event_id" value="<?= htmlspecialchars($event['event_id']) ?>">
                                            <button type="submit">Join Event</button>
                                        </form>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span>Member profile required</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</body>
</html>