<?php

include_once(dirname(__DIR__) . '/templates/tpl_common.php');

if (isset($_SESSION['email']))
    die(header('Location: ./profile.php'));

draw_header("Login");
?>
<style>
    /* Add the following styles to your existing CSS or create a new stylesheet */

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.user-form {
    max-width: 400px;
    margin: 50px auto;
    background: #C5E4F1;
    border-radius: 8px;
    padding: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    background-size: cover;
    background-position: center;
    position: relative;
}

.login-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

.login-form input {
    width: calc(100% - 20px); /* Adjust the width as needed */
    padding: 10px;
    margin-bottom: 16px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

input[type="submit"] {
    background-color: #4caf50;
    color: #fff;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #45a049;
}   

footer {
    margin-top: 20px;
    text-align: center;
}

footer a {
    color: #4caf50;
}

footer a:hover {
    text-decoration: underline;
}

</style>
<section class="user-form">
    <form method="post" action="../actions/user/action_login.php">
        <input hidden name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <label for="email" style="font-weight:bold;">Email:</label>
        <input type="email" name="email" placeholder="example@email.com" required>
        <label for="password" style="font-weight:bold;">Password:</label>
        <input type="password" name="password" placeholder="password" required>
        <input type="submit" value="Login" class="large-text">
    </form>


    <footer style="background:transparent;">
        <p>Do you want to create an account? <a href="register.php">Sign Up!</a></p>
    </footer>
</section>

<?php
draw_footer();
?>