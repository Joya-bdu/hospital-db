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

if (isset($_POST['update_doctor'])) {
    $doctorId = $_POST['doctorId']; // Doctor ID to identify the doctor to update
    $supervisorId = $_POST['supervisorId'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $streetAddress = $_POST['streetAddress'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $insuranceNetwork = $_POST['insuranceNetwork'];

    // Update existing doctor information in the database
    $sql = "UPDATE doctor SET 
            SupervisorId = '$supervisorId', 
            FirstName = '$firstName', 
            LastName = '$lastName', 
            Email = '$email', 
            Phone = '$phone', 
            StreetAdress = '$streetAddress', 
            City = '$city', 
            State = '$state', 
            InsuranceNetwork = '$insuranceNetwork' 
            WHERE DoctorId = '$doctorId'";

    if ($conn->query($sql) === TRUE) {
        echo "Doctor updated successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Doctor</title>
    <style>
        /* Add your styling here */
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

    <h2>Update Doctor</h2>

    <div class="form-container">
        <form method="POST" action="">
            <input type="number" name="doctorId" placeholder="Doctor ID" required>
            <input type="text" name="supervisorId" placeholder="Supervisor ID" required>
            <input type="text" name="firstName" placeholder="First Name" required>
            <input type="text" name="lastName" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="streetAddress" placeholder="Street Address" required>
            <input type="text" name="city" placeholder="City" required>
            <input type="text" name="state" placeholder="State" required>
            <input type="text" name="insuranceNetwork" placeholder="Insurance Network" required>
            <button type="submit" name="update_doctor">Update Doctor</button>
        </form>
    </div>
    <a href="javascript:history.back()" class="back-home">Back</a>
    <a href="index.html" class="home-button">Home</a>
</body>
</html>