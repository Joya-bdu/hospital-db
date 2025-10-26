<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "hospital");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if nurseId is set and is a valid integer
if (isset($_POST['nurseId']) && is_numeric($_POST['nurseId'])) {
    $nurseId = intval($_POST['nurseId']); // Cast to integer to avoid SQL injection

    // Debugging: Check if nurseId is passed correctly
    echo "<p>Nurse ID: " . $nurseId . "</p>";

    // Query to get nurse details
    $nurseQuery = "SELECT * FROM nurse WHERE NurseId = $nurseId";
    $nurseResult = $conn->query($nurseQuery);

    if ($nurseResult->num_rows > 0) {
        echo "<h2>Nurse Details:</h2>";
        while ($row = $nurseResult->fetch_assoc()) {
            echo "<div class='nurse-details'>";
            echo "<p><strong>ID:</strong> " . $row['NurseId'] . "</p>";
            echo "<p><strong>Name:</strong> " . $row['FirstName'] . " " . $row['LastName'] . "</p>";
            echo "<p><strong>Email:</strong> " . $row['Email'] . "</p>";
            echo "<p><strong>Phone:</strong> " . $row['Phone'] . "</p>";
            echo "</div>";
        }

        // Query to get nurse-ward assignment details
        $nurseWardQuery = "SELECT * FROM nurseward WHERE NurseId = $nurseId";
        $nurseWardResult = $conn->query($nurseWardQuery);

        if ($nurseWardResult->num_rows > 0) {
            echo "<h2>Nurse-Ward Assignments:</h2>";
            echo "<table border='1' style='margin: auto; width: 80%;'>";
            echo "<tr><th>Ward ID</th><th>Shift</th><th>Shift Time</th></tr>";
            while ($row = $nurseWardResult->fetch_assoc()) {
                echo "<tr><td>" . $row['WardId'] . "</td><td>" . $row['Shift'] . "</td><td>" . $row['ShiftTime'] . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No ward assignments found for this nurse.</p>";
        }

    } else {
        echo "<h2>No nurse found with ID: $nurseId</h2>";
    }
} else {
    echo "<h2>Please enter a valid Nurse ID to search.</h2>";
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Nurse</title>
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
            color: #000000; /* Nurse details title color */
            margin-top: 20px;
        }

        .nurse-details {
            background: rgba(0, 128, 0, 0.7); /* Semi-transparent box */
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            margin-top: 20px;
            text-align: left;
        }

        img {
            max-width: 150px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        p {
            margin: 5px 0;
        }

        table tr {
            color: black; /* Set text color for table rows */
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
    <form method="POST" action="nurse_page.php">
        <input type="number" name="nurseId" placeholder="Enter Nurse ID" required>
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