<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "hospital");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch insurance payment details
$insurancePaymentQuery = "SELECT * FROM insurancepayment";
$insurancePaymentResult = $conn->query($insurancePaymentQuery);

// Fetch insurance policy details
$insurancePolicyQuery = "SELECT * FROM insurancepolicy";
$insurancePolicyResult = $conn->query($insurancePolicyQuery);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insurance Details</title>
    <style>
        body {
            background-image: url('images/background.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            color: white;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        h1 {
            color: greenyellow; /* Set the title text color */
            font-size: 50px;
            margin-top: 100px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .container {
            text-align: center;
            margin-top: 50px;
        }

        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 80%;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #fff;
        }

        th {
            background-color: #1E90FF;
            color: white;
        }

        td {
            background-color: #4682B4;
            color: white;
        }

        /* Style for the buttons */
        .button {
            background-color: #1E90FF;
            color: white;
            padding: 15px 30px;
            border-radius: 5px;
            display: inline-block;
            font-size: 18px;
            margin: 15px;
            text-decoration: none;
        }

        .button:hover {
            background-color: #4682B4;
        }

        .back-button {
            background-color: #FF6347;
            color: blue;
            padding: 10px 20px;
            border-radius: 5px;
            display: inline-block;
            font-size: 18px;
            margin-top: 20px;
            text-decoration: none;
        }

        .back-button:hover {
            background-color: #FF4500;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Insurance Details</h1>

        <!-- Insurance Payment Table -->
        <h2>Insurance Payment</h2>
        <?php
        if ($insurancePaymentResult->num_rows > 0) {
            echo "<table><tr><th>Payment Number</th><th>Policy Number</th><th>Applied Deductible</th></tr>";
            while ($row = $insurancePaymentResult->fetch_assoc()) {
                echo "<tr><td>" . $row['PaymentNumber'] . "</td><td>" . $row['PolicyNumber'] . "</td><td>" . $row['AppliedDeductible'] . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No insurance payment data found.</p>";
        }
        ?>

        <!-- Insurance Policy Table -->
        <h2>Insurance Policy</h2>
        <?php
        if ($insurancePolicyResult->num_rows > 0) {
            echo "<table><tr><th>Policy Number</th><th>Insurance Network</th><th>Policy Name</th><th>Description</th><th>Deductible</th><th>Co-pay</th></tr>";
            while ($row = $insurancePolicyResult->fetch_assoc()) {
                echo "<tr><td>" . $row['PolicyNumber'] . "</td><td>" . $row['InsuranceNetwork'] . "</td><td>" . $row['PolicyName'] . "</td><td>" . $row['Description'] . "</td><td>" . $row['Deductible'] . "</td><td>" . $row['Co_pay'] . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No insurance policy data found.</p>";
        }
        ?>

        <!-- Back Button -->
        <a href="index.html" class="back-button">Back</a>
    </div>

</body>
</html>

<?php
// Close connection
$conn->close();
?>