<?php
require_once 'dbcon.php'; // $conn = new mysqli(...)

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);

    // 1. Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result(); // ✅ Needed to free connection
    $exists = $stmt->num_rows > 0;
    $stmt->close();

    if ($exists) {
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", time() + 1800);

        // 2. Delete old tokens
        $stmt = $conn->prepare("DELETE FROM password_reset WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->close();

        // 3. Insert new token
        $stmt = $conn->prepare("INSERT INTO password_reset (email, token, expires_at) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $token, $expires);
        $stmt->execute();
        $stmt->close();

        // 4. Send email
        $resetLink = "http://localhost/practical/reset_password.php?token=$token";
        mail($email, "Reset Password", "Click here to reset your password: $resetLink");

        echo "If this email exists, a reset link has been sent.";
    } else {
        echo "If this email exists, a reset link has been sent.";
    }
}
?>
