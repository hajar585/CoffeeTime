<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeTime - Login</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<!----------------------------------PHP CODE------------------------------------------------->

<?php
session_start();
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo "Remplir tous les champs";
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user'] = $user['username']; 
        $_SESSION['email'] = $user['email'];

        header("Location: dashboard.php");
        exit;

    } else {
        echo "Email ou mot de passe incorrect";
    }
}
?>

<!----------------------------------HTML CODE------------------------------------------------->

<div class="logreg-box">
    <div class="form-box login">
        <form method="POST">
            <h2>Sing In</h2>

            <div class="input-box">
                <span class="icon">
                    <i class="fa-solid fa-envelope" style="color: #e4e4e4;"></i>
                </span>
                <input type="email" name="email" required>
                <label for="email">Email</label>
            </div>

            <div class="input-box">
                <span class="icon">
                    <i class="fa-solid fa-lock" style="color: #e4e4e4;"></i>
                </span>
                <input type="password" name="password" required>
                <label for="password">Password</label>
            </div>

            <button type="submit" class="btn">Sign in</button>

            <div class="divider">
                <span>OR</span>
            </div>

            <div class="login-register">
                <a href="register.php"><button type="button" class="btn-register">Create a new account</button></a>
            </div>

            <div class="contact">
                <i class="fa-brands fa-linkedin-in" style="color: #b07e13;"></i>
                <i class="fa-brands fa-facebook" style="color: #b07e13;"></i>
                <i class="fa-brands fa-instagram" style="color: #b07e13;"></i>
                <i class="fa-brands fa-twitter" style="color: #b07e13;"></i>
                
            </div>
        </form>
    </div>
</div>

</body>
</html>
