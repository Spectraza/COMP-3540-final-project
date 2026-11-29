<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>TRU Gaming Club Registration</h2>


<?php if(!empty($_SESSION['error'])): ?>
    <p style="color:red">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form method="POST"
      action="index.php?url=register">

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

    <button type="submit">
        Register
    </button>

</form>
    </br>
    <a href="index.php?url=login">Already have an account?</a>
</body>
</html>
