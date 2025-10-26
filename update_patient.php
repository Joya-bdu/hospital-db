<?php
session_start();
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
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['update_patient'])) {
    $patientId = $_POST['patientId']; // Patient ID to update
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

    // Update patient details in the database
    $sql = "UPDATE patient 
            SET RoomId = '$roomId', 
                FirstName = '$firstName', 
                LastName = '$lastName', 
                Email = '$email', 
                Phone = '$phone', 
                StreetAdress = '$streetAddress', 
                City = '$city', 
                State = '$state', 
                Zipcode = '$zipcode', 
                Allergies = '$allergies', 
                ChronicDisease = '$chronicDisease', 
                OtherHealthConcerns = '$otherHealthConcerns', 
                PolicyNumber = '$policyNumber', 
                PharmacyId = '$pharmacyId' 
            WHERE PatientId = '$patientId'";

    if ($conn->query($sql) === TRUE) {
        echo "Patient details updated successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient</title>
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
    </style>
</head>
<body>

    <h2>Update Patient Details</h2>

    <div class="form-container">
        <form method="POST" action="">
            <input type="number" name="patientId" placeholder="Patient ID (required)" required>
            <input type="number" name="roomId" placeholder="Room ID">
            <input type="text" name="firstName" placeholder="First Name">
            <input type="text" name="lastName" placeholder="Last Name">
            <input type="email" name="email" placeholder="Email">
            <input type="text" name="phone" placeholder="Phone Number">
            <input type="text" name="streetAddress" placeholder="Street Address">
            <input type="text" name="city" placeholder="City">
            <input type="text" name="state" placeholder="State">
            <input type="text" name="zipcode" placeholder="Zipcode">
            <input type="text" name="allergies" placeholder="Allergies">
            <input type="text" name="chronicDisease" placeholder="Chronic Disease">
            <input type="text" name="otherHealthConcerns" placeholder="Other Health Concerns">
            <input type="number" name="policyNumber" placeholder="Policy Number">
            <input type="number" name="pharmacyId" placeholder="Pharmacy ID">
            <button type="submit" name="update_patient">Update Patient</button>
        </form>
    </div>
    <a href="javascript:history.back()" class="back-home">Back</a>
    <a href="index.html" class="home-button">Home</a>
</body>
</html>