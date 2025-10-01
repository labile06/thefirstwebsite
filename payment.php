<?php
include 'dbcon.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
    }

    .payment-container {
      width: 400px;
      margin: 60px auto;
      padding: 25px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
    }

    h2 {
      text-align: center;
    }

    input, button {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      background: #28a745;
      color: white;
      border: none;
      cursor: pointer;
    }

    button:hover {
      background: #218838;
    }

    .mpesa-btn {
      background: #1BAE0E; /* Safaricom green */
    }

    .mpesa-btn:hover {
      background: #15920B;
    }
  </style>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) {
    $name = $_POST['name'];
    $card = $_POST['card_number'];
    $expiry = $_POST['expiry'];
    $cvv = $_POST['cvv'];
    $amount = $_POST['amount'];

    $sql = "INSERT INTO payment (name, card_number, expiry, cvv, amount)
            VALUES ('$name', '$card', '$expiry', '$cvv', '$amount')";

    if ($conn->query($sql) === TRUE) {
        echo "Payment Successful!";
    } else {
        echo "Error: " . $conn->error;
    }
    $conn->close();
}
?>

<div class="payment-container">
  <h2>Payment Form</h2>
  <form id="paymentForm" action="payment.php" method="POST">
    <label>Name on Card</label>
    <input type="text" name="name" required>

    <label>Card Number</label>
    <input type="text" name="card_number" maxlength="16" required>

    <label>Expiry Date</label>
    <input type="text" name="expiry" placeholder="MM/YY" required>

    <label>CVV</label>
    <input type="text" name="cvv" maxlength="4" required>

    <label>Amount</label>
    <input type="number" name="amount" required>

    <button type="submit">Pay Now</button>
  </form>

  <!-- M-Pesa Payment Button -->
  <button class="mpesa-btn" onclick="payViaMpesa()">Pay via M-Pesa</button>
</div>

<script>
function payViaMpesa() {
    let amount = document.querySelector('input[name="amount"]').value;
    let phone = prompt("Enter your M-Pesa phone number (e.g. 2547XXXXXXXX):");
    
    if (!amount || !phone) {
        alert("Please enter amount and phone number.");
        return;
    }

    fetch("mpesa_payment.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ phone: phone, amount: amount })
    })
    .then(res => res.json())
    .then(data => {
        alert("Payment request sent. Check your phone to enter your M-Pesa PIN.");
        console.log(data);
    })
    .catch(err => console.error(err));
}
</script>

</body>
</html>
