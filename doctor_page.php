<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "hospital");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$doctorId = "";
$doctorDetails = null;
$appointments = null;
$specialities = null;

// Check if doctorId is set and is a valid integer
if (isset($_POST['doctorId']) && is_numeric($_POST['doctorId'])) {
    $doctorId = intval($_POST['doctorId']); // Cast to integer to avoid SQL injection

    // Query to get doctor details
    $doctorQuery = "SELECT * FROM doctor WHERE DoctorId = $doctorId";
    $doctorResult = $conn->query($doctorQuery);

    if ($doctorResult->num_rows > 0) {
        $doctorDetails = $doctorResult->fetch_assoc();
    }

    // Query to get doctor-patient details (appointments)
    $doctorPatientQuery = "SELECT * FROM doctor_patient WHERE DoctorId = $doctorId";
    $appointments = $conn->query($doctorPatientQuery);

    // Query to get doctor-speciality details
    $doctorSpecialityQuery = "SELECT s.SpecialityId, s.SpecialityName FROM doctor_speciality ds 
                              JOIN speciality s ON ds.SpecialityId = s.SpecialityId 
                              WHERE ds.DoctorId = '$doctorId'";
    $specialities = $conn->query($doctorSpecialityQuery);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Details</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }
        .container {
            width: 80%;
            max-width: 1200px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #4CAF50;
            text-align: center;
        }
        .doctor-details, .appointments, .specialities {
            margin: 20px 0;
        }
        .appointments table, .specialities ul {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }
        .appointments th, .appointments td, .specialities li {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .appointments th {
            background-color: #f1f1f1;
        }
        .button-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .button, .home-button {
            padding: 12px 24px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .button:hover, .home-button:hover {
            background-color: #45a049;
        }
        .home-button {
            background-color: #555;
        }
        .home-button:hover {
            background-color: #444;
        }
        .search-form {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        .search-form input[type="number"], .search-form input[type="submit"] {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .search-form input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        .search-form input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Search Form -->
    <div class="search-form">
        <form method="POST" action="">
            <input type="number" name="doctorId" placeholder="Enter Doctor ID" required value="<?php echo $doctorId; ?>">
            <input type="submit" value="Search">
        </form>
    </div>

    <?php if (!empty($doctorDetails)) { ?>
        <div class="doctor-details">
            <h2>Doctor Details</h2>
            <p><strong>ID:</strong> <?php echo $doctorDetails['DoctorId']; ?></p>
            <p><strong>Name:</strong> <?php echo $doctorDetails['FirstName'] . " " . $doctorDetails['LastName']; ?></p>
            <p><strong>Email:</strong> <?php echo $doctorDetails['Email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $doctorDetails['Phone']; ?></p>
        </div>

        <!-- Buttons -->
        <div class="button-container">
            <form method="POST" action="">
                <input type="hidden" name="doctorId" value="<?php echo $doctorId; ?>">
                <input type="submit" name="action" value="Appointments" class="button">
                <input type="submit" name="action" value="Specialities" class="button">
            </form>
        </div>

        <?php
        if (isset($_POST['action'])) {
            if ($_POST['action'] == 'Appointments') {
                if ($appointments->num_rows > 0) {
                    echo "<h2>Doctor-Patient Appointments</h2>";
                    echo "<table>";
                    echo "<tr><th>Patient ID</th><th>Appointment Date</th></tr>";
                    while ($row = $appointments->fetch_assoc()) {
                        echo "<tr><td>" . $row['PatientId'] . "</td><td>" . $row['AptDate'] . "</td></tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p>No appointments found for this doctor.</p>";
                }
            } elseif ($_POST['action'] == 'Specialities') {
                if ($specialities->num_rows > 0) {
                    echo "<h2>Doctor Specialities</h2>";
                    echo "<ul>";
                    while ($row = $specialities->fetch_assoc()) {
                        echo "<li>Speciality ID: " . $row['SpecialityId'] . " - " . $row['SpecialityName'] . "</li>";
                    }
                    echo "</ul>";
                } else {
                    echo "<p>No specialities found for this doctor.</p>";
                }
            }
        }
        ?>
    <?php } else {
        if (!empty($doctorId)) {
            echo "<h2>No doctor found with ID: $doctorId</h2>";
        }
    } ?>

    <!-- Buttons -->
    <div class="button-container">
        <a href="javascript:history.back()" class="button">Back</a>
        <a href="index.html" class="home-button">Home</a>
    </div>
</div>

</body>
</html>

<?php
// Close connection
$conn->close();
?>