<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeTime - Register</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<!----------------------------------PHP CODE------------------------------------------------->

<?php
require 'config.php';

$message = "";
$type = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password) || empty($username)) {
        $message = "Fill in all fields";
        $type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid Email";
        $type = "error";
    } elseif (strlen($password) < 6) {
        $message = "Weak password";
        $type = "error";
    } else {

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $message = "Email address already used";
            $type = "error";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashedPassword]);

            $message = "Account successfully created";
            $type = "success";
        }
    }
}
?>

<!----------------------------------HTML CODE-------------------------------------------------> 

<div class="container">
    <div class="header">
        <div class="logo">
            <span class="icon">
            <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
            fill="#b07e13" viewBox="0 0 24 24" >
            <!--Boxicons v3.0.8 https://boxicons.com | License  https://docs.boxicons.com/free-->
            <path d="m17.55,7.17c-.29-.19-.65-.22-.97-.08-.31.14-.53.44-.58.78,0,.01-.08.57-.38,1.28-.06-.81-.27-1.69-.73-2.6-1.07-2.14-4.2-4.29-4.33-4.38-.31-.21-.71-.22-1.04-.04-.33.18-.53.54-.52.92,0,.02.02,1.83-2.48,4.33-2.3,2.3-3.52,4.81-3.52,7.26,0,3.48,2.46,7.36,6,7.36.38,0,.73-.21.89-.55s.13-.74-.09-1.05c-1.2-1.6-1.04-3.09-.55-4.21.7,3.56,2.84,5.81,5.75,5.81s6-1.96,6-7.5c0-4.98-3.31-7.24-3.45-7.33Zm-2.55,12.83c-2.39,0-4-2.61-4-6.5,0-.39-.23-.75-.59-.91-.13-.06-.27-.09-.41-.09-.24,0-.47.08-.66.25-1.28,1.12-2.99,3.64-2.3,6.49-1.23-1.02-2.05-2.9-2.05-4.59,0-1.9,1.02-3.93,2.94-5.85,1.59-1.59,2.36-2.99,2.73-4.03.91.76,1.99,1.78,2.44,2.69.72,1.43.71,2.87-.03,4.66-.16.39-.06.85.26,1.13.32.28.78.33,1.15.12,1.65-.93,2.53-2.36,3-3.49.71.9,1.51,2.42,1.51,4.62,0,5.1-3.06,5.5-4,5.5Z"/>
            </svg>
        </span>
        <span class="name">CoffeeTime</span>
        </div>
        <div class="motivation">
            <h3 style="color: #363636;">Join us at our cafe and enjoy a unique experience</h3>
            <p style="color: #363636;">Create an account to discover our offers and enjoy warm moments.</p>
        </div>
    
        <?php if (!empty($message)): ?>
            <div class="msg <?php echo $type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

    <div class="logreg-box">
    <div class="form-box login">
        <form method="POST">
            <div class="input-box">
                <span class="icon">
                    <i class="fa-solid fa-user" style="color: #e4e4e4;"></i>
                </span>
                <input type="text" name="username" required>
                <label for="email">Username</label>
            </div> 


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

            <div class="terms">
                <p>
                    By clicking "Register," you agree to create an account and to our website's 
                    <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.

                    The Privacy Policy explains how we use the information we collect when you 
                    create your account. For example, we use this information to offer, personalize,
                    and improve our products.
                </p>
            </div>

            <button type="submit" class="btn">Sign up</button>

            <div class="divider">
                <span>OR</span>
            </div>

            <div class="login-register">
                <a href="login.php"><button type="button" class="btn-register">I already have an account</button></a>
            </div>

        </form>
    </div>
</div>
</div>

</body>
</html>

