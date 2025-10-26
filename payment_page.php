<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital";

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialization
$message = "";
$paymentDetails = null;

// Process "Pay Now" submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay'])) {
    $paymentNumber = $_POST['paymentNumber'];
    $amountPaid = $_POST['amountPaid'];

    // Start transaction
    $conn->begin_transaction();

    try {
        // Fetch the current payment details
        $sql = "SELECT * FROM payment WHERE PaymentNumber = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $paymentNumber);
        $stmt->execute();
        $result = $stmt->get_result();
        $payment = $result->fetch_assoc();

        if ($payment) {
            $currentAmountPaid = $payment['AmountPaid'];
            $totalAmountDue = $payment['TotalAmountDue'];
            $newAmountPaid = $currentAmountPaid + $amountPaid;

            // Calculate new balance
            $currentBalance = $totalAmountDue - $newAmountPaid;
            if ($currentBalance < 0) {
                throw new Exception("Amount exceeds the total amount due. Payment failed.");
            }

            // Update payment record
            $sql = "UPDATE payment 
                    SET AmountPaid = ?, CurrentBalance = ? 
                    WHERE PaymentNumber = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("dii", $newAmountPaid, $currentBalance, $paymentNumber);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $conn->commit();
                $message = "Payment successful! Please check your updated payment details below.";

                // Fetch updated payment details
                $sql = "SELECT * FROM payment WHERE PaymentNumber = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $paymentNumber);
                $stmt->execute();
                $result = $stmt->get_result();
                $paymentDetails = $result->fetch_assoc();
            } else {
                throw new Exception("Payment update failed. Please try again.");
            }
        } else {
            throw new Exception("Payment not found. Please check the Payment Number.");
        }
    } catch (Exception $e) {
        $conn->rollback();
        $message = $e->getMessage();
    }

    $stmt->close();
}

// Fetch payment details for a specific Payment Number
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['viewDetails'])) {
    $paymentNumber = $_POST['paymentNumberDetails'];
    $sql = "SELECT * FROM payment WHERE PaymentNumber = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $paymentNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    $paymentDetails = $result->fetch_assoc();
    if (!$paymentDetails) {
        $message = "No payment details found for Payment Number: $paymentNumber.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
        }
        form {
            margin: 20px 0;
        }
        input, button {
            padding: 10px;
            margin: 5px 0;
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #007BFF;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            background-color: #e0ffe0;
            color: #006400;
        }
        .error {
            background-color: #ffe0e0;
            color: #a10000;
        }
        .details {
            text-align: left;
            margin-top: 20px;
        }
        .details p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Payment System</h1>

        <!-- Display Message -->
        <?php if (!empty($message)): ?>
            <div class="message <?= isset($paymentDetails) ? '' : 'error' ?>"><?= $message ?></div>
        <?php endif; ?>

        <!-- View Payment Details -->
        <form method="POST">
            <input type="number" name="paymentNumberDetails" placeholder="Enter Payment Number" required>
            <button type="submit" name="viewDetails">View Payment Details</button>
        </form>

        <!-- Pay Now -->
        <form method="POST">
            <input type="number" name="paymentNumber" placeholder="Enter Payment Number" required>
            <input type="number" name="amountPaid" placeholder="Enter Amount to Pay" step="0.01" required>
            <button type="submit" name="pay">Pay Now</button>
        </form>

        <!-- Payment Details -->
        <?php if ($paymentDetails): ?>
            <div class="details">
                <h3>Payment Details</h3>
                <p><strong>Payment Number:</strong> <?= $paymentDetails['PaymentNumber'] ?></p>
                <p><strong>Patient ID:</strong> <?= $paymentDetails['PatientId'] ?></p>
                <p><strong>Treatment ID:</strong> <?= $paymentDetails['TreatmentId'] ?></p>
                <p><strong>Total Amount Due:</strong> <?= $paymentDetails['TotalAmountDue'] ?></p>
                <p><strong>Amount Paid:</strong> <?= $paymentDetails['AmountPaid'] ?></p>
                <p><strong>Current Balance:</strong> <?= $paymentDetails['CurrentBalance'] ?></p>
            </div>
        <?php endif; ?>
    </div>

<a href="javascript:history.back()" class="back-home">Back</a>
    <a href="index.html" class="home-button">Home</a>
</body>
</html>

<?php $conn->close(); ?>