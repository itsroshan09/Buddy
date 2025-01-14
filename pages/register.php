<?php

include_once(dirname(__DIR__) . '/templates/tpl_common.php');

if (isset($_SESSION['email']))
    die(header('Location: ./profile.php'));

draw_header("Register", NULL, array("register.js"));
?>
<style>
    /* Add the following styles to your existing CSS or create a new stylesheet */

/* Add the following styles to your existing CSS or create a new stylesheet */

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.user-form {
    max-width: 500px;
    margin: 50px auto;
    background-color: #fff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    background: #C5E4F1;
    background-size: cover;
    background-position: center;
    position: relative;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input {
    width: calc(100% +50%); /* Adjust the width as needed */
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
    <form method="post" action="../actions/user/action_register.php">
        <input hidden name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <label for="name">Name:</label>
        <input type="text" name="name" placeholder="name" pattern="^[a-zA-Z-'À-ú ]+$" onkeyup="checkName()" onBlur="checkName()" oninvalid="invalidName(this);" required>
        <label for="phone">Phone number:</label>
        <input type="tel" name="phone" placeholder="9123456789"  required>
        <label for="email">Email:</label>
        <input type="email" name="email" placeholder="example@email.com" pattern="(^[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+$)" onkeyup="checkEmail()" onBlur="checkEmail()" oninvalid="invalidEmail(this);" required>
        <label for="password">Password:</label>
        <input type="password" name="password" placeholder="password" pattern="^\S*(?=\S{8,})(?=\S*[a-z])(?=\S*[A-Z])(?=\S*[\d])\S*$" onkeyup="checkPassword()" onBlur="checkPassword()" oninvalid="invalidPassword(this);" required>
        <input type="submit" value="Register" class="large-text">
    </form>

    <footer style="background:transparent;">
        <p>Already have an account? <a href="login.php" style="color:blue;">Login!</a></p>
    </footer>
</section>


<?php
    draw_footer();
?>