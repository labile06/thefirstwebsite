<?php
require 'dbcon.php'; // Database connection

$token = $_GET['token'] ?? '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password === $confirm_password) {
        // Check if token exists and is not expired
        $stmt = $conn->prepare("SELECT id FROM users WHERE reset_token=? AND reset_expire > NOW()");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {
            // Hash new password
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            // Update password & clear token
            $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expire=NULL WHERE id=?");
            $stmt->execute([$hashedPassword, $user['id']]);

            $message = "<div class='success'>Password has been reset successfully. <a href='login.php'>Login now</a></div>";
        } else {
            $message = "<div class='error'>Invalid or expired token.</div>";
        }
    } else {
        $message = "<div class='error'>Passwords do not match.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password</title>
<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

body{
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: #f3f4f6;
}

.container{
    background: #fff;
    padding: 30px 25px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    width: 350px;
    text-align: center;
}

h2{
    margin-bottom: 20px;
    color: #333;
}

form input{
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
}

form button{
    width: 100%;
    padding: 12px;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s ease;
}

form button:hover{
    background: #1d4ed8;
}

.success, .error{
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 8px;
    font-size: 14px;
}

.success{background: #d1fae5; color: #065f46;}
.error{background: #fee2e2; color: #b91c1c;}

a{
    color: #2563eb;
    text-decoration: none;
}
a:hover{
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Reset Password</h2>
    <?php echo $message; ?>
    <form method="POST">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <input type="password" name="password" placeholder="Enter new password" required>
        <input type="password" name="confirm_password" placeholder="Confirm new password" required>
        <button type="submit">Reset Password</button>
    </form>
</div>
</body>
</html>
