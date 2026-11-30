<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
              integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">

        <style>
            body {
                display: grid;
                place-items: center;
                margin: 0;
                min-height: 100vh;
                background-image: linear-gradient(to bottom right, black, purple);
            }

            .card {
                width: 320px;
                border: none;
            }

            .card-body {

            }

            .card-title {
                margin: auto;
            }

            input {
                background-color: transparent;
                border-color: #676767;
                border-width: 1px 1px 1px 1px;
                border-radius: 5px;
                border-style: solid;
                width: 100%;
                /*color: #b3b3b3;*/
            }

            label {
                width: 100%;
            }

            a {
                text-decoration: none;
            }

            .form-username, .form-password {
                margin-top: 15px;
            }

            #password {
                margin-bottom: 10px;
            }

            .checkbox {
                display: flex;
            }
        </style>
</head>
<body>

<div class="card">
    <?php if(!empty($_SESSION['error'])): ?>
        <p style="color:red">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <div class="card-body">
        <h4 class="card-title">Log in</h4>
        <form method="POST" action="index.php?url=login">
            <p class="form-username">Username</p>
            <label>
                <input type="text" required>
            </label>
            <p class="form-password">Password</p>
            <label>
                <input id="password" type="password" required>
            </label>
            <div class="checkbox">
                <label for="remember-check" style="width: auto"> Remember me?</label>
                <input id="remember-check" style="width: auto; margin-left: 5px; margin-top: 3px" type="checkbox">
            </div>

        </form>
        <p class="card-subtitle"><a href="#">Forgot password?</a></p>
        <p class="card-subtitle" style="margin-bottom: 5px"><a href="#">Create new account</a></p>
        <button class="btn-solid theme-primary mx-auto" type="submit">Log in</button>
        <a href="home.html" class="btn-solid theme-primary mx-auto">Log in</a>
    </div>
</div>


<!-- <a href="index.php?url=register">Register</a> -->
<!-- <a href='index.php?url=logout'>Logout</a> -->

</body>
</html>
