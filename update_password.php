<?php
include 'dbcon.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Find reset request
    $stmt = $pdo->prepare("SELECT * FROM password_reset WHERE token = ? AND expires_at > NOW()");
    $stmt->execute([$token]);
    $resetRequest = $stmt->fetch();

    if ($resetRequest) {
        $email = $resetRequest['email'];

        // Update user password
        $pdo->prepare("UPDATE users SET password = ? WHERE email = ?")
            ->execute([$newPassword, $email]);

        // Delete token
        $pdo->prepare("DELETE FROM password_reset WHERE email = ?")->execute([$email]);

        echo "Password updated successfully! You can now <a href='login.php'>login</a>.";
    } else {
        echo "Invalid or expired token.";
    }
}
?>

