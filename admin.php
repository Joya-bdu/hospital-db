<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital"; // Your database name is 'hospital'

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle doctor deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_doctor_id'])) {
    $doctor_id = $_POST['delete_doctor_id'];

    // SQL query to delete doctor
    $deleteDoctorSql = "DELETE FROM doctor WHERE DoctorId = ?";
    $stmt = $conn->prepare($deleteDoctorSql);
    $stmt->bind_param("i", $doctor_id); // Bind doctor_id as an integer
    if ($stmt->execute()) {
        echo "<script>alert('Doctor deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting doctor');</script>";
    }
    $stmt->close();
}

// Handle patient deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_patient_id'])) {
    $patient_id = $_POST['delete_patient_id'];

    // SQL query to delete patient
    $deletePatientSql = "DELETE FROM patient WHERE PatientId = ?";
    $stmt = $conn->prepare($deletePatientSql);
    $stmt->bind_param("i", $patient_id); // Bind patient_id as an integer
    if ($stmt->execute()) {
        echo "<script>alert('Patient deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting patient');</script>";
    }
    $stmt->close();
}

// Fetch doctors and patients from database to display in the dropdown
$doctorResult = $conn->query("SELECT DoctorId, FirstName, LastName FROM doctor");
$patientResult = $conn->query("SELECT PatientId, FirstName, LastName FROM patient");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        /* Body Section with Background Image */
        body {
            font-family: 'Roboto', sans-serif;
            background: url('images/new-background.jpg') no-repeat center center fixed; /* Set the image as background */
            background-size: cover; /* Ensure the background image covers the entire screen */
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-attachment: fixed;
        }

        /* Optional: You can add a gradient overlay to darken the background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3); /* Black overlay with 30% opacity */
            z-index: -1; /* Keep the overlay behind content */
        }

        /* Header Section */
        .header {
            background-color: rgba(0, 188, 212, 0.7); /* Semi-transparent teal background */
            color: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            width: 80%;
            text-align: center;
            margin-bottom: 50px;
margin-top: 500px;
        }

        .header h1 {
            font-size: 36px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 18px;
            font-weight: 300;
            color: #ececec;
        }

        /* Main Container */
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        /* Admin Dashboard Buttons */
        .admin-options {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
            width: 80%;
        }

        .admin-options a {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            font-size: 18px;
            text-decoration: none;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease-in-out;
            position: relative;
        }

        .admin-options a:hover {
            background-color: #45a049;
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .admin-options a:active {
            transform: translateY(2px);
        }

        /* Delete Sections */
        .list-section {
            margin-top: 40px;
            padding: 30px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 650px;
        }

        .list-section h2 {
            font-size: 24px;
            color: #4CAF50;
            margin-bottom: 20px;
            text-align: center;
        }

        select, button {
            padding: 12px;
            margin: 15px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 16px;
            width: 100%;
            background-color: #fafafa;
            box-sizing: border-box;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        select:focus, button:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.3);
        }

        button {
            background-color: #e74c3c;
            color: white;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #c0392b;
        }

        .home-button {
            display: inline-block;
            background-color: #00bcd4;
            color: white;
            padding: 15px 25px;
            font-size: 18px;
            text-decoration: none;
            border-radius: 12px;
            margin-top: 40px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .home-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Media Query for Smaller Screens */
        @media (max-width: 768px) {
            .admin-options a {
                padding: 15px;
                font-size: 16px;
            }

            .list-section {
                width: 90%;
            }

            .home-button {
                font-size: 16px;
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <h1>Welcome to Admin Dashboard</h1>
            <p>Manage Doctors and Patients with ease</p>
        </div>

        <!-- Admin Options Section -->
        <div class="admin-options">
            <a href="add_doctor.php">Add Doctor</a>
            <a href="update_doctor.php">Update Doctor Info</a>
            <a href="add_patient.php">Add Patient</a>
            <a href="update_patient.php">Update Patient Info</a>
        </div>

        <!-- Delete Doctor Section -->
        <div class="list-section">
            <h2>Delete Doctor</h2>
            <form method="POST">
                <select name="delete_doctor_id">
                    <option value="">Select Doctor to Delete</option>
                    <?php if ($doctorResult->num_rows > 0): ?>
                        <?php while ($doctor = $doctorResult->fetch_assoc()): ?>
                            <option value="<?php echo $doctor['DoctorId']; ?>">
                                <?php echo $doctor['FirstName'] . ' ' . $doctor['LastName']; ?>
                            </option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option value="">No doctors found</option>
                    <?php endif; ?>
                </select>
                <button type="submit" class="delete-button">Delete Doctor</button>
            </form>
        </div>

        <!-- Delete Patient Section -->
        <div class="list-section">
            <h2>Delete Patient</h2>
            <form method="POST">
                <select name="delete_patient_id">
                    <option value="">Select Patient to Delete</option>
                    <?php if ($patientResult->num_rows > 0): ?>
                        <?php while ($patient = $patientResult->fetch_assoc()): ?>
                            <option value="<?php echo $patient['PatientId']; ?>">
                                <?php echo $patient['FirstName'] . ' ' . $patient['LastName']; ?>
                            </option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option value="">No patients found</option>
                    <?php endif; ?>
                </select>
                <button type="submit" class="delete-button">Delete Patient</button>
            </form>
        </div>

        <!-- Home Button -->
        <a href="index.html" class="home-button">Back to Home</a>
    </div>

</body>
</html>