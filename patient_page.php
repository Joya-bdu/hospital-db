<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "hospital");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if PatientId is set and is a valid integer
if (isset($_POST['patientId']) && is_numeric($_POST['patientId'])) {
    $patientId = intval($_POST['patientId']); // Cast to integer to avoid SQL injection

    // Query to get patient details
    $sql = "SELECT * FROM patient WHERE PatientId = $patientId";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<h2>Patient Details:</h2>";
        while ($row = $result->fetch_assoc()) {
            echo "<div class='patient-details'>";
            echo "<p><strong>Patient ID:</strong> " . $row['PatientId'] . "</p>";
            echo "<p><strong>First Name:</strong> " . $row['FirstName'] . "</p>";
            echo "<p><strong>Last Name:</strong> " . $row['LastName'] . "</p>";
            echo "<p><strong>Email:</strong> " . $row['Email'] . "</p>";
            echo "<p><strong>Phone:</strong> " . $row['Phone'] . "</p>";
            echo "<p><strong>Address:</strong> " . $row['StreetAdress'] . ", " . $row['City'] . ", " . $row['State'] . " - " . $row['Zipcode'] . "</p>";
            echo "<p><strong>Allergies:</strong> " . $row['Allergies'] . "</p>";
            echo "<p><strong>Chronic Disease:</strong> " . $row['ChronicDisease'] . "</p>";
            echo "<p><strong>Other Health Concerns:</strong> " . $row['OtherHealthConcerns'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "<h2>No patient found with ID: $patientId</h2>";
    }
} else {
    echo "<h2>Please enter a valid Patient ID to search.</h2>";
}

// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Patient</title>
    <style>
        body {
            background-image: url('images/background.jpg'); /* Background image */
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            color: white;
            text-align: center;
        }

        h2 {
            color: #000000; /* Patient details title color */
            margin-top: 20px;
        }

        .patient-details {
            background: rgba(0, 128, 0, 0.7); /* Semi-transparent box */
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            margin-top: 20px;
            text-align: left;
        }

        p {
            margin: 5px 0;
        }

        /* Style for buttons */
        .button-container {
            margin-top: 20px;
        }

        .button {
            background-color: #1E90FF; /* Blue background */
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            display: inline-block;
            font-size: 18px;
            margin: 5px;
            text-decoration: none;
        }

        .button:hover {
            background-color: #4682B4; /* Darker blue on hover */
        }

        .home-button {
    background-color: #FF8C00; /* Orange background */
}

.home-button:hover {
    background-color: #FF7F50; /* Coral color on hover */
}       
        /* Search form style */
        .search-form {
            margin-top: 30px;
            padding: 10px;
            background: rgba(0, 0, 0, 0.5); /* Semi-transparent box */
            border-radius: 10px;
            display: inline-block;
        }

        .search-form input[type="number"] {
            padding: 10px;
            font-size: 18px;
            margin-right: 10px;
            border-radius: 5px;
            border: none;
        }

        .search-form input[type="submit"] {
            padding: 10px 20px;
            font-size: 18px;
            background-color: #1E90FF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .search-form input[type="submit"]:hover {
            background-color: #4682B4;
        }
    </style>
</head>
<body>

<!-- Search Form -->
<div class="search-form">
    <form method="POST" action="patient_page.php">
        <input type="number" name="patientId" placeholder="Enter Patient ID" required>
        <input type="submit" value="Search">
    </form>
</div>

<!-- Buttons -->
<div class="button-container">
    <a href="javascript:history.back()" class="button">Back</a>
    
    <a href="index.html" class="home-button">Home</a>
</div>

</body>
</html>