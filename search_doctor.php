<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "hospital");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if doctorId is set
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Doctor</title>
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
            color: #000000; /* Doctor details title color */
            margin-top: 20px;
        }

        .doctor-details {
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

        /* Style for the back button */
        .back-button {
            background-color: #1E90FF; /* Blue background */
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            display: inline-block;
            font-size: 18px;
            margin-top: 20px;
            text-decoration: none;
        }

        .back-button:hover {
            background-color: #4682B4; /* Darker blue on hover */
        }
    </style>
</head>
<body>

<?php
if (isset($_POST['doctorId'])) {
    $doctorId = intval($_POST['doctorId']);

    // Query to get doctor details
    $sql = "SELECT * FROM doctor WHERE DoctorId = $doctorId";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<h2>Doctor Details:</h2>";
        while ($row = $result->fetch_assoc()) {
            echo "<div class='doctor-details'>";

            // Set the path to the doctor's image
            $doctorImage = "images/doctor_" . $row['DoctorId'] . ".png";

            // Check if the image file exists
            if (file_exists($doctorImage)) {
                echo "<img src='$doctorImage' alt='Doctor Image'>";
            } else {
                echo "<p><strong>Image:</strong> No image available for this doctor.</p>";
            }

            // Display doctor details
            echo "<p><strong>ID:</strong> " . $row['DoctorId'] . "</p>";
            echo "<p><strong>Name:</strong> " . $row['FirstName'] . " " . $row['LastName'] . "</p>";
            echo "<p><strong>Email:</strong> " . $row['Email'] . "</p>";
            echo "<p><strong>Phone:</strong> " . $row['Phone'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "<h2>No doctor found with ID: $doctorId</h2>";
    }
} else {
    echo "<h2>Please enter a Doctor ID to search.</h2>";
}

// Close connection
$conn->close();
?>

<!-- Back button -->
<a href="javascript:history.back()" class="back-button">Back</a>

</body>
</html>