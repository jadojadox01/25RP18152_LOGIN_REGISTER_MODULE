<?php
session_start();

// If form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if registered user exists in session
    if (isset($_SESSION['email']) && isset($_SESSION['password'])) {
        if ($email === $_SESSION['email'] && $password === $_SESSION['password']) {
            $_SESSION['username'] = $_SESSION['first_name'] . " " . $_SESSION['last_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Access Denied: Incorrect Email or Password";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['error_message'] = "No registered user found. Please register first.";
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial; background-color: #f7f7f7; }
        .container { width: 400px; margin: 100px auto; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
        input[type="submit"] { background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background-color: #45a049; }
        .error-message { color: red; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <?php
    if (isset($_SESSION['success_message'])) {
        echo "<p style='color:green;text-align:center;'>" . $_SESSION['success_message'] . "</p>";
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo "<p class='error-message'>" . $_SESSION['error_message'] . "</p>";
        unset($_SESSION['error_message']);
    }
    ?>
    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Login">
    </form>
</div>
</body>
</html>
