<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if (isset($_POST['add_patient'])) {
    // Retrieve form data
    $patientId = $_POST['patientId'];
    $roomId = $_POST['roomId'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $streetAddress = $_POST['streetAddress'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zipcode = $_POST['zipcode'];
    $allergies = $_POST['allergies'];
    $chronicDisease = $_POST['chronicDisease'];
    $otherHealthConcerns = $_POST['otherHealthConcerns'];
    $policyNumber = $_POST['policyNumber'];
    $pharmacyId = $_POST['pharmacyId'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO patient (PatientId, RoomId, FirstName, LastName, Email, Phone, StreetAdress, City, State, Zipcode, Allergies, ChronicDisease, OtherHealthConcerns, PolicyNumber, PharmacyId)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissssssssssiii", $patientId, $roomId, $firstName, $lastName, $email, $phone, $streetAddress, $city, $state, $zipcode, $allergies, $chronicDisease, $otherHealthConcerns, $policyNumber, $pharmacyId);

    // Execute the query
    if ($stmt->execute()) {
        echo "New patient added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 50px;
        }
        .form-container {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            margin: 0 auto;
        }
        .form-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .form-container button {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .form-container button:hover {
            background-color: #45a049;
        }
        .back-home, .home-button {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }
        .back-home:hover, .home-button:hover {
            color: #45a049;
        }
    </style>
</head>
<body>

    <h2>Add New Patient</h2>

    <div class="form-container">
        <form method="POST" action="">
            <input type="number" name="patientId" placeholder="Patient ID" required>
            <input type="number" name="roomId" placeholder="Room ID" required>
            <input type="text" name="firstName" placeholder="First Name" required>
            <input type="text" name="lastName" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="streetAddress" placeholder="Street Address" required>
            <input type="text" name="city" placeholder="City" required>
            <input type="text" name="state" placeholder="State" required>
            <input type="text" name="zipcode" placeholder="Zipcode" required>
            <input type="text" name="allergies" placeholder="Allergies">
            <input type="text" name="chronicDisease" placeholder="Chronic Disease">
            <input type="text" name="otherHealthConcerns" placeholder="Other Health Concerns">
            <input type="number" name="policyNumber" placeholder="Policy Number" required>
            <input type="number" name="pharmacyId" placeholder="Pharmacy ID" required>
            <button type="submit" name="add_patient">Add Patient</button>
        </form>
    </div>
    <a href="javascript:history.back()" class="back-home">Back</a>
    <a href="index.html" class="home-button">Home</a>
</body>
</html>