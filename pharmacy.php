<?php
// Database connection details
$servername = "localhost"; // Replace with your database host
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "hospital"; // Replace with your database name

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$pharmacy = null;
$error = null;

// Handle the search form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pharmacy_id'])) {
    $pharmacyId = intval($_POST['pharmacy_id']);

    // Query to fetch pharmacy details by PharmacyId
    $sql = "SELECT * FROM pharmacy WHERE PharmacyId = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $pharmacyId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $pharmacy = $result->fetch_assoc();
    } else {
        $error = "No pharmacy found with ID: $pharmacyId";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Search</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .form-container {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="number"] {
            padding: 10px;
            width: 200px;
            font-size: 16px;
            margin-right: 10px;
        }
        .button {
            background-color: #1E90FF;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .button:hover {
            background-color: #4682B4;
        }
        .pharmacy-details {
            width: 60%;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Search Pharmacy Details</h1>

    <!-- Search Form -->
    <div class="form-container">
        <form method="POST" action="">
            <input type="number" name="pharmacy_id" placeholder="Enter Pharmacy ID" required>
            <button type="submit" class="button">Search</button>
        </form>
    </div>

    <!-- Error Message -->
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <!-- Pharmacy Details -->
    <?php if ($pharmacy): ?>
        <div class="pharmacy-details">
            <h2>Pharmacy Details</h2>
            <p><strong>Pharmacy ID:</strong> <?php echo $pharmacy['PharmacyId']; ?></p>
            <p><strong>Store Name:</strong> <?php echo $pharmacy['StoreNName']; ?></p>
            <p><strong>Street Address:</strong> <?php echo $pharmacy['StreetAddress']; ?></p>
            <p><strong>City:</strong> <?php echo $pharmacy['City']; ?></p>
            <p><strong>State:</strong> <?php echo $pharmacy['State']; ?></p>
            <p><strong>Zipcode:</strong> <?php echo $pharmacy['Zipcode']; ?></p>
            <p><strong>Phone:</strong> <?php echo $pharmacy['Phone']; ?></p>
            <p><strong>Lead Pharmacist:</strong> <?php echo $pharmacy['LeadPharmacist']; ?></p>
            <p><strong>Email:</strong> <?php echo $pharmacy['Email']; ?></p>
        </div>
    <?php endif; ?>

    <!-- Back Button -->
    <div style="text-align: center;">
        <a href="index.html" class="button">Back to Home</a>
    </div>
</body>
</html>

<?php
// Close connection
$conn->close();
?>