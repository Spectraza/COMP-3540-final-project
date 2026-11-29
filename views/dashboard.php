<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard</title>
    </head>
    <body>
        <header>
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
            <a href="index.php?url=events">Events</a>
            <a href="index.php?url=logout">Logout</a>
        </header>

        <hr>

        <?php if(!empty($_SESSION['error'])): ?>
            <p style="color:red">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if(!empty($_SESSION['success'])): ?>
            <p style="color:green">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </p>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if($_SESSION['role'] === 'admin'): ?>
            <section>
                <h3>Admin Controls</h3>
                <p>Manage club user accounts and member profiles:</p>
                <a href="index.php?url=members">Manage Users & Members</a>
            </section>

        <?php elseif (!empty($member)): ?>
            <h3>Profile:</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($member['first_name'] . ' ' . $member['last_name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($member['email']) ?></p>
            <p><strong>Gamertag:</strong> <?= htmlspecialchars($member['gamertag']) ?></p>
            <p><strong>Preferred Platform:</strong> <?= htmlspecialchars($member['gaming_platform']) ?></p>
            <p><strong>Favorite Game:</strong> <?= htmlspecialchars($member['favorite_game']) ?></p>
            <p><strong>TRU Program:</strong> <?= htmlspecialchars($member['program']) ?></p>
            <hr>
        <details>
            <summary style="cursor: pointer; font-weight: bold;">Change Password</summary>
            <form method="POST" action="index.php?url=changePassword">
                <input type="password" name="current_password" placeholder="Current Password" required><br>
                <input type="password" name="new_password" placeholder="New Password" required><br>
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required><br>
                <button type="submit">Update Password</button>
            </form>
        </details>
    <hr>
    <!-- <p>Welcome <?php echo htmlspecialchars($_SESSION['username']); ?></p> -->

        <!-- <?php elseif(empty($_SESSION['member_id']) || !is_numeric($_SESSION['member_id'])): ?>
    <div class="membership-box">
        <h2>Become a Member</h2>
        <form method="POST" action="index.php?url=becomeMember">
            <input type="text" name="first_name" placeholder="First Name"required></br>
            <input type="text" name="last_name" placeholder="Last Name"required></br>
            <input type="email" name="email"placeholder="Email" required></br>
            <input type="text" name="gamertag" placeholder="Gamertag"required></br>
            
            <select name="gaming_platform" required>
                <option value="" disabled selected>Select your preferred platform</option>
                <option value="PC">PC</option>
                <option value="PlayStation">PlayStation</option>
                <option value="Xbox">Xbox</option>
                <option value="Nintendo Switch">Nintento Switch</option>
                <option value="Other">Other</option>
            </select></br>

            <input type="text" name="favorite_game" placeholder="Favorite Game" required></br>
            <input type="text" name="program" placeholder="TRU Program" required></br>

    <button type="submit">
        Become a Member
    </button>
      </form>
    </div> -->
<?php else: ?>
    <p>Your account is active, but an admin has not set up your member profile yet.</p>
<?php endif; ?>
    </body>
</html>