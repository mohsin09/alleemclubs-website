<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>

<body>

<h2>Login</h2>
<p>Welcome back! Please login to your account.</p>

<div class="card-body">

    <?php
    if (isset($_SESSION['auth_status'])) {
        echo '<div class="alert alert-danger">';
        echo $_SESSION['auth_status'];
        echo '</div>';

        unset($_SESSION['auth_status']);
    }
    ?>

    <form action="logincode.php" method="POST">

        <div class="input-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your email"
                required
            >
        </div>

        <div class="input-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                required
            >
        </div>

        <div class="options">
            <label>
                <input type="checkbox" name="remember">
                Remember me
            </label>

            <a href="#">Forgot Password?</a>
        </div>

        <button
            type="submit"
            name="login_btn"
            class="btn-primary btn-block">
            Login
        </button>

    </form>

</div>

</body>
</html>