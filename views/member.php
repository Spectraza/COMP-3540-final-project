<!DOCTYPE html>
<html>
<head>
    <title>Manage Members</title>
</head>
<body>

<h2>TRU Gaming Club Members</h2>

<a href="index.php?url=dashboard">Dashboard</a>
<a href="index.php?url=logout">Logout</a>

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


<h3>Create User</h3>
<form method="POST"
      action="index.php?url=createMember">

    <p>
        Username
    </p>

    <input
        type="text"
        name="username"
        required>

    <br><br>

    <p>
        Password
    </p>

    <input
        type="password"
        name="password"
        required>

    <br><br>

     <p>
        Role
    </p>

    <select name="role" id="roleSelect" required>
        <option value="member" selected>Member</option>
        <option value="admin">Admin</option>
    </select>

    <br><br>

    <div id="memberFieldsSection">
        <h2>Member Details</h2>
            <input type="text" name="first_name" placeholder="First Name"required></br>
            <input type="text" name="last_name" placeholder="Last Name"required></br>
            <input type="email" name="email"placeholder="Email" required></br>
            <input type="text" name="gamertag" placeholder="Gamertag"required></br>
            
            <select name="gaming_platform" required>
                <option value="" disabled selected>Preferred Platform</option>
                <option value="PC">PC</option>
                <option value="PlayStation">PlayStation</option>
                <option value="Xbox">Xbox</option>
                <option value="Nintendo Switch">Nintento Switch</option>
                <option value="Other">Other</option>
            </select></br>

            <input type="text" name="favorite_game" placeholder="Favorite Game" required></br>
            <input type="text" name="program" placeholder="TRU Program" required></br>
    </div>

    <button type="submit">
        Create Account
    </button>

</form>

<hr>

<section>
    <h3>All Users & Members</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Member ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Gamertag</th>
                <th>Platform</th>
                <th>Favorite Game</th>
                <th>Program</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($allAccounts as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['user_id']) ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['role']) ?></td>
                    <td><?= htmlspecialchars($row['member_id'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars(trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?: 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['email'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['gamertag'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['gaming_platform'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['favorite_game'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['program'] ?? 'N/A') ?></td>
                    <td>
                        <!-- UPDATE: Collapsible Edit Form -->
                        <details>
                            <summary style="cursor: pointer;">Edit</summary>
                            <form method="POST" action="index.php?url=updateMember">
                                <input type="hidden" name="user_id" value="<?= htmlspecialchars($row['user_id']) ?>">
                                
                                <input type="text" name="username" value="<?= htmlspecialchars($row['username']) ?>" placeholder="Username" required><br>
                                
                                <select name="role" required>
                                    <option value="member" <?= $row['role'] === 'member' ? 'selected' : '' ?>>Member</option>
                                    <option value="admin" <?= $row['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select><br>

                                <input type="text" name="first_name" value="<?= htmlspecialchars($row['first_name'] ?? '') ?>" placeholder="First Name"><br>
                                <input type="text" name="last_name" value="<?= htmlspecialchars($row['last_name'] ?? '') ?>" placeholder="Last Name"><br>
                                <input type="email" name="email" value="<?= htmlspecialchars($row['email'] ?? '') ?>" placeholder="Email"><br>
                                <input type="text" name="gamertag" value="<?= htmlspecialchars($row['gamertag'] ?? '') ?>" placeholder="Gamertag"><br>

                                <select name="gaming_platform">
                                    <option value="">Select Platform</option>
                                    <?php foreach (['PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Other'] as $plat): ?>
                                        <option value="<?= $plat ?>" <?= ($row['gaming_platform'] ?? '') === $plat ? 'selected' : '' ?>>
                                            <?= $plat ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select><br>

                                <input type="text" name="favorite_game" value="<?= htmlspecialchars($row['favorite_game'] ?? '') ?>" placeholder="Favorite Game"><br>
                                <input type="text" name="program" value="<?= htmlspecialchars($row['program'] ?? '') ?>" placeholder="TRU Program"><br>

                                <button type="submit">Save</button>
                            </form>
                        </details>

                        <!-- DELETE -->
                        <?php if ($row['user_id'] != $_SESSION['user_id']): ?>
                            <form method="POST" action="index.php?url=deleteMember" onsubmit="return confirm('Delete this user and member profile?');" style="margin-top: 5px;">
                                <input type="hidden" name="user_id" value="<?= htmlspecialchars($row['user_id']) ?>">
                                <button type="submit" style="color: red;">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<script>
    const roleSelect = document.getElementById('roleSelect');
    const memberSection = document.getElementById('memberFieldSection');
    const memberInputs =memberSection.querySelectorAll('input, select');

    roleSelect.addEventListener('change', function(){
        const isAdmin = this.value === 'admin';

        memberSection.style.display = isAdmin ? 'none' : 'block';

        memberInputs.forEach(input =>{
            input.disabled = isAdmin;
        });
    });
</script>

</body>
</html>
